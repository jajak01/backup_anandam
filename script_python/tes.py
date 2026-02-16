import gspread
from oauth2client.service_account import ServiceAccountCredentials
import pymysql

def clean_number(val):
    """
    Parse a value coming from Google Sheets into an int/float or None.
    - Handles formats like:
      "2.763.900", "2,763,900", "1.234,56", "90,58%", "(1.234)", " 1 234 567 "
    - Returns None if empty or zero.
    """
    if val is None:
        return None

    if isinstance(val, int):
        return None if val == 0 else int(val)

    if isinstance(val, float):
        if val == 0.0:
            return None
        return int(val) if val.is_integer() else float(val)

    s = str(val).strip()
    if s == "":
        return None

    has_percent = s.endswith("%")
    if has_percent:
        s = s[:-1].strip()

    for ch in ("\u00A0", "\u202F", "\u2009", " "):
        s = s.replace(ch, "")

    if s.startswith("(") and s.endswith(")"):
        s = "-" + s[1:-1]

    if "." in s and "," in s:
        if s.rfind(",") > s.rfind("."):
            s = s.replace(".", "")
            s = s.replace(",", ".")
        else:
            s = s.replace(",", "")
    else:
        if s.count(".") > 1:
            s = s.replace(".", "")
        if s.count(",") > 1:
            s = s.replace(",", "")
        if "," in s and "." not in s:
            s = s.replace(",", ".")

    cleaned = []
    for ch in s:
        if ch.isdigit() or ch in ".-":
            cleaned.append(ch)
    s = "".join(cleaned)

    if s in ("", "-", "."):
        return None

    try:
        num = float(s)
    except:
        return None

    return None if num == 0 else (int(num) if num.is_integer() else num)


def run_tkdn_etl(target_conn):
    print("\n--- Starting ETL for TKDN (Google Sheets → MySQL) ---")

    SCOPE = [
        "https://spreadsheets.google.com/feeds",
        "https://www.googleapis.com/auth/drive",
    ]

    CREDS = ServiceAccountCredentials.from_json_keyfile_name(
        "etl/service_account.json", SCOPE
    )
    gc = gspread.authorize(CREDS)

    SHEET_KEY = "173w5Y8hynv8lOphrsjtCx0tc8CJIQThuLrMIttwtw30"
    SHEET_NAME = "TKDN"

    sh = gc.open_by_key(SHEET_KEY)
    sheet = sh.worksheet(SHEET_NAME)
    rows = sheet.get_all_records()

    cursor = target_conn.cursor()

    # TRUNCATE tabel TKDN
    cursor.execute("TRUNCATE anandam_tkdn")

    # TKDN versi baru (19 kolom)
    insert_sql = """
        INSERT INTO anandam_tkdn
        (kategori, modal, dealer, principle, tayang, sertifikat_tkdn, persentase,
         no_merek, nama_lengkap, spesifikasi_lengkap, distri,
         processor, ram, ssd, hdd, vga, layar, os, garansi)
        VALUES (%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s)
    """

    for r in rows:
        data = (
            r.get("KATEGORI", ""),
            clean_number(r.get("MODAL")),
            clean_number(r.get("DEALER")),
            clean_number(r.get("PRINCIPLE")),
            clean_number(r.get("TAYANG")),
            r.get("SERTIFIKAT TKDN", ""),
            clean_number(r.get("PERSENTASE")),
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
            r.get("GARANSI", "")
        )
        cursor.execute(insert_sql, data)

    target_conn.commit()
    cursor.close()

    print(f"--- TKDN ETL Completed. Imported {len(rows)} rows ---")
    print("✔ SUCCESS: TKDN data saved to MySQL.\n")


if __name__ == "__main__":
    print("Running TKDN ETL...")

    conn = pymysql.connect(
        host="192.168.10.90",
        user="apipkalcer",
        password="Letmein99+",
        database="gudang",
        charset="utf8mb4",
        cursorclass=pymysql.cursors.Cursor
    )

    run_tkdn_etl(conn)
    conn.close()

    print("Done.")
