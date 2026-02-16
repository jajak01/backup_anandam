import warnings
warnings.filterwarnings("ignore", category=FutureWarning)

import re
import mysql.connector
from google.oauth2.service_account import Credentials
from googleapiclient.discovery import build

SPREADSHEET_ID = "173w5Y8hynv8lOphrsjtCx0tc8CJIQThuLrMIttwtw30"
RANGE_NAME = "PRICELIST!A:D"   # HASIL QUERY
SERVICE_ACCOUNT_FILE = r"C:\xampp\htdocs\anandam\script_python\service_account.json"

target_params = {
    'host': '127.0.0.1',
    'port': 3307,
    'user': 'root',
    'password': '',
    'database': 'gudang',
    'charset': 'utf8',
    'use_unicode': True
}

def clean_number(v):
    if not v:
        return None
    c = re.sub(r"[^\d]", "", str(v))
    return int(c) if c.isdigit() else None

def get_connection():
    return mysql.connector.connect(**target_params)

def read_sheet():
    creds = Credentials.from_service_account_file(
        SERVICE_ACCOUNT_FILE,
        scopes=["https://www.googleapis.com/auth/spreadsheets.readonly"]
    )
    service = build("sheets", "v4", credentials=creds)

    sheet = service.spreadsheets().values().get(
        spreadsheetId=SPREADSHEET_ID,
        range=RANGE_NAME
    ).execute()

    return sheet.get("values", [])

def etl_pricelist_komponen():
    data = read_sheet()
    final_rows = []

    for r in data:
        # Minimal 4 kolom sesuai SELECT: Col1, Col2, Col3, Col18
        r = r + [""] * (4 - len(r))

        # *** PERUBAHAN DI SINI ***
        # spek dan nama dibalik (spek ambil dari Col1, nama ambil dari Col2)
        spek  = r[0].strip()  # Col1 -> Sekarang menjadi SPEK
        nama  = r[1].strip()  # Col2 -> Sekarang menjadi NAMA
        # *************************
        
        mybiz = r[2].strip()  # Col3
        harga = clean_number(r[3])  # Col18

        if not nama:
            continue

        # *** PERUBAHAN DI SINI ***
        # Order di final_rows.append() tetap (spek, nama, harga)
        # Sesuai urutan kolom di tabel SQL
        final_rows.append((spek, nama, harga))
        # *************************

    conn = get_connection()
    cur = conn.cursor()

    # Truncate table dulu
    cur.execute("TRUNCATE TABLE anandam_pricelist_komponen")

    sql = """
        INSERT INTO anandam_pricelist_komponen (spek, nama, harga)
        VALUES (%s, %s, %s)
    """

    cur.executemany(sql, final_rows)
    conn.commit()

    cur.close()
    conn.close()

    print("Selesai ETL Pricelist Komponen → anandam_pricelist_komponen")
    return len(final_rows)

if __name__ == "__main__":
    total = etl_pricelist_komponen()
    print("Total row masuk:", total)
