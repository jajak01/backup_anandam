import warnings
warnings.filterwarnings("ignore", category=FutureWarning)

import re
import mysql.connector
from google.oauth2.service_account import Credentials
from googleapiclient.discovery import build

# ================================
# KONFIGURASI
# ================================
SPREADSHEET_ID = "173w5Y8hynv8lOphrsjtCx0tc8CJIQThuLrMIttwtw30"
RANGE_NAME = "Sheet11!A2:V"
SERVICE_ACCOUNT_FILE = r"C:\xampp\htdocs\anandam\script_python\service_account.json"

db_params = {
    'host': '127.0.0.1',
    'port': 3307,
    'user': 'root',
    'password': '',
    'database': 'gudang',
    'charset': 'utf8mb4',
    'use_unicode': True
}

# ================================
# FUNGSI BANTU
# ================================
def clean_number(v):
    if v is None or v == "":
        return None
    c = re.sub(r"[^\d]", "", str(v))
    return int(c) if c.isdigit() else None

def get_connection():
    conn = mysql.connector.connect(**db_params)
    cur = conn.cursor()
    cur.execute("SET NAMES utf8mb4")
    return conn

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

# ================================
# ETL MODAL FINAL (KOMPONEN + LAPTOP)
# ================================
def etl_modal_final():
    data = read_sheet()

    if not data:
        print("Sheet kosong.")
        return None

    final_rows = []

    # ============================
    # 1?? MODAL KOMPONEN (DARI SHEET)
    # ============================
    for row in data:
        row = row + [""] * 22

        item_name   = row[0]               # A
        modal_awal  = clean_number(row[7]) # H
        kategori    = row[8].strip()       # I
        modal_final = clean_number(row[21])# V

        if item_name.strip() == "":
            continue

        # skip NB (karena NB dari pricelist)
        if kategori.upper() == "NB":
            continue

        final_rows.append((item_name, modal_awal, modal_final, kategori))

    conn = get_connection()
    cur = conn.cursor()

    # bersihin dulu
    cur.execute("TRUNCATE TABLE anandam_modal_final")

    sql = """
        INSERT INTO anandam_modal_final
        (item_name, modal_awal, modal_final, kategori)
        VALUES (%s, %s, %s, %s)
    """
    cur.executemany(sql, final_rows)

    print(f"Modal komponen masuk: {len(final_rows)}")

    # ============================
    # 2?? MODAL LAPTOP (DARI PRICELIST)
    # ============================
    sql_laptop = """
        INSERT INTO anandam_modal_final
        (item_name, modal_awal, modal_final, kategori)
        SELECT
            mybiz,
            modal_awal,
            modal_baru,
            'NB'
        FROM anandam_pricelist
        WHERE mybiz IS NOT NULL
          AND mybiz <> ''
    """
    cur.execute(sql_laptop)

    conn.commit()

    print("Modal laptop (NB) masuk dari pricelist")

    cur.close()
    conn.close()

    print("Selesai ETL MODAL FINAL (komponen + laptop)")

if __name__ == "__main__":
    etl_modal_final()