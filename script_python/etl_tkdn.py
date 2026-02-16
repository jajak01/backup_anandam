import gspread
from oauth2client.service_account import ServiceAccountCredentials
import pymysql

def clean_number(val):
    if val is None:
        return None

    if isinstance(val, int):
        return None if val == 0 else val

    if isinstance(val, float):
        if val == 0.0:
            return None
        return int(val)

    s = str(val).strip()
    if s == "":
        return None

    # persen
    if s.endswith("%"):
        s = s[:-1].strip()

    # hapus spasi aneh
    for ch in ("\u00A0", "\u202F", "\u2009", " "):
        s = s.replace(ch, "")

    # (1.234) -> -1234
    if s.startswith("(") and s.endswith(")"):
        s = "-" + s[1:-1]

    dot_count = s.count(".")
    comma_count = s.count(",")

    # KASUS PENTING 🔥
    # 197.500 → ribuan (bukan desimal)
    if dot_count == 1 and comma_count == 0:
        left, right = s.split(".")
        if len(right) == 3:
            s = left + right

    # 197,500 → ribuan
    elif comma_count == 1 and dot_count == 0:
        left, right = s.split(",")
        if len(right) == 3:
            s = left + right
        else:
            s = left + "." + right

    # 1.234.567 atau 1,234,567
    elif dot_count > 1:
        s = s.replace(".", "")
    elif comma_count > 1:
        s = s.replace(",", "")

    # bersihin karakter aneh
    s = "".join(ch for ch in s if ch.isdigit() or ch in ".-")

    if s in ("", "-", "."):
        return None

    try:
        num = float(s)
    except:
        return None

    return int(num)

def row_to_dict(headers, row):
    return {headers[i]: row[i] if i < len(row) else "" for i in range(len(headers))}

def run_tkdn_etl(target_conn):
    print("\n--- Starting ETL for TKDN (Google Sheets → MySQL) ---")

    SCOPE = [
        "https://spreadsheets.google.com/feeds",
        "https://www.googleapis.com/auth/drive",
    ]

    CREDS = ServiceAccountCredentials.from_json_keyfile_name(
        r"C:\xampp\htdocs\anandam\script_python\service_account.json", SCOPE
    )
    gc = gspread.authorize(CREDS)

    SHEET_KEY = "173w5Y8hynv8lOphrsjtCx0tc8CJIQThuLrMIttwtw30"
    SHEET_NAME = "TKDN"

    sh = gc.open_by_key(SHEET_KEY)
    sheet = sh.worksheet(SHEET_NAME)
    values = sheet.get_all_values()
    headers = values[0]
    rows = values[1:]

    cursor = target_conn.cursor()
    cursor.execute("TRUNCATE anandam_tkdn")

    insert_sql = """
        INSERT INTO anandam_tkdn
        (kategori, modal, dealer, principle, tayang, sertifikat_tkdn, persentase,
         no_merek, nama_lengkap, spesifikasi_lengkap, distri,
         processor, ram, ssd, hdd, vga, layar, os, garansi)
        VALUES (%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s)
    """

    for row in rows:
        r = row_to_dict(headers, row)

        data = (
            r.get("KATEGORI", ""),
            clean_number(r.get("MODAL", "")),
            clean_number(r.get("DEALER", "")),
            clean_number(r.get("PRINCIPLE", "")),
            clean_number(r.get("TAYANG", "")),
            r.get("SERTIFIKAT TKDN", ""),
            clean_number(r.get("PERSENTASE", "")),

            r.get("NO MEREK", ""),
            r.get("NAMA LENGKAP", ""),
            r.get("SPESIFIKASI LENGKAP", ""),
            r.get("DISTRI", ""),

            r.get("PROCESSOR", ""),
            r.get("RAM", ""),
            r.get("SSD", ""),
            r.get("HDD", ""),
            r.get("VGA", ""),
            r.get("LAYAR", ""),
            r.get("OS", ""),
            r.get("GARANSI", ""),
        )

        cursor.execute(insert_sql, data)

    target_conn.commit()
    cursor.close()

    print(f"--- TKDN ETL Completed. Imported {len(rows)} rows ---")
    print("✔ SUCCESS: TKDN data saved to MySQL.\n")

if __name__ == "__main__":
    print("Running TKDN ETL...")

    # koneksi MySQL
    conn = pymysql.connect(
        host="127.0.0.1",
        user="root",
        password="",
        database="gudang",
        charset="utf8mb4",
        port=3307,
        cursorclass=pymysql.cursors.Cursor
    )

    run_tkdn_etl(conn)

    conn.close()
    print("Done.")
