import warnings
warnings.filterwarnings("ignore", category=FutureWarning)

import re
import mysql.connector
from google.oauth2.service_account import Credentials
from googleapiclient.discovery import build

# =========================
# CONFIG
# =========================

SPREADSHEET_ID = "1SL-MlEODzp5y7I6LgzVzqJDhcKaVjUeRrs8kT5la7VY"
RANGE_NAME = "PRICELIST!A12:O"
SERVICE_ACCOUNT_FILE = r"C:\xampp\htdocs\anandam\script_python\service_account.json"

DB_CONFIG = {
    'host': '127.0.0.1',
    'port': 3307,
    'user': 'root',
    'password': '',
    'database': 'gudang',
    'charset': 'utf8mb4',
    'use_unicode': True
}

# =========================
# SHEET COLUMN MAPPING (0-based index)
# =========================

COL = {
    "NAMA": 0,         # A
    "SPEK": 1,         # B
    "MYBIZ": 4,        # E
    "MODAL_LAMA": 10,  # K
    "MODAL_BARU": 11,  # L
    "MODAL_2026": 13,  # N
    "TUMPUKAN": 14,    # O
}

TOTAL_COLS = 15  # A..O

# =========================
# UTILS
# =========================

def clean_number(v):
    if v is None or v == "":
        return None
    c = re.sub(r"[^\d]", "", str(v))
    return int(c) if c.isdigit() else None

def get_connection():
    conn = mysql.connector.connect(**DB_CONFIG)
    cur = conn.cursor()
    cur.execute("SET NAMES utf8mb4")
    return conn

# =========================
# GOOGLE SHEET
# =========================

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

# =========================
# ETL
# =========================

def etl_pricelist_lt2():
    raw_data = read_sheet()

    # -------------------------
    # Normalize row length
    # -------------------------
    rows = []
    for r in raw_data:
        r = r + [""] * (TOTAL_COLS - len(r))
        rows.append(r)

    # -------------------------
    # Filter valid rows
    # -------------------------
    filtered = []
    for r in rows:
        if r[COL["NAMA"]] != "" and r[COL["MYBIZ"]] != "" and r[COL["MYBIZ"]] != "INPUT MYBIZ":
            filtered.append(r)

    # -------------------------
    # Extract needed columns
    # -------------------------
    extracted = []
    for r in filtered:
        extracted.append([
            r[COL["NAMA"]],
            r[COL["SPEK"]],
            r[COL["MYBIZ"]],
            r[COL["MODAL_LAMA"]],
            r[COL["MODAL_BARU"]],
            r[COL["MODAL_2026"]],
            r[COL["TUMPUKAN"]],
        ])

    # -------------------------
    # Forward fill SPEK & TUMPUKAN
    # -------------------------
    last_spek = ""
    last_tumpukan = ""

    for row in extracted:
        # spek
        if row[1] != "":
            last_spek = row[1]
        else:
            row[1] = last_spek

        # tumpukan
        if row[6] != "":
            last_tumpukan = row[6]
        else:
            row[6] = last_tumpukan

    # -------------------------
    # Parse & clean numbers
    # -------------------------
    final_rows = []

    for r in extracted:
        nama = r[0]
        spek = r[1]
        mybiz = r[2]

        modal_lama = clean_number(r[3])
        modal_baru = clean_number(r[4])
        modal_2026 = clean_number(r[5])

        tumpukan = r[6]

        sebelum, sesudah = None, None

        if isinstance(tumpukan, str) and tumpukan.strip() != "":
            parts = tumpukan.strip().split()
            if len(parts) == 1:
                sesudah = clean_number(parts[0])
            else:
                sebelum = clean_number(parts[0])
                sesudah = clean_number(parts[1])

        final_rows.append((
            nama, spek, mybiz,
            modal_lama, modal_baru, modal_2026,
            tumpukan, sebelum, sesudah
        ))

    # -------------------------
    # Insert to DB
    # -------------------------
    conn = get_connection()
    cur = conn.cursor()

    cur.execute("TRUNCATE TABLE anandam_pricelist")

    sql = """
        INSERT INTO anandam_pricelist
        (nama, spek, mybiz, kategori, modal_awal, modal_baru, modal_2026, tumpukan, sebelum, sesudah)
        VALUES (%s, %s, %s, 'lt2', %s, %s, %s, %s, %s, %s)

    """

    cur.executemany(sql, final_rows)
    conn.commit()

    cur.close()
    conn.close()

    print("Selesai ETL Pricelist LT2")
    print("Total row:", len(final_rows))

    return len(final_rows)

# =========================
# MAIN
# =========================

if __name__ == "__main__":
    etl_pricelist_lt2()
