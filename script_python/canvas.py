#!/usr/bin/env python3
import warnings
warnings.filterwarnings("ignore", category=FutureWarning)

import mysql.connector
from google.oauth2.service_account import Credentials
from googleapiclient.discovery import build

# ================================
# KONFIGURASI
# ================================
SPREADSHEET_ID = "173w5Y8hynv8lOphrsjtCx0tc8CJIQThuLrMIttwtw30"
RANGE_NAME = "DATA_USER!A2:Z"   # isi sesuai sheet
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
# KONEKSI DB
# ================================
def get_connection():
    conn = mysql.connector.connect(**db_params)
    cur = conn.cursor()
    cur.execute("SET NAMES utf8mb4")
    return conn, cur

# ================================
# BACA GOOGLE SHEET
# ================================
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
# ETL ANANDAM CANVAS
# ================================
def etl_anandam_canvas():
    data = read_sheet()

    if not data:
        print("Sheet kosong.")
        return

    rows_insert = []

    for row in data:
        # pastikan panjang row aman
        row = row + [""] * 10

        # ============================
        # MAPPING KOLOM (SESUAIKAN)
        # ============================
        kategori        = row[0].strip()  # kolom A
        nama_instansi   = row[1].strip()  # kolom B
        provinsi        = row[2].strip()  # kolom C
        kabupaten       = row[3].strip()  # kolom D
        kecamatan       = row[4].strip()  # kolom E

        # skip baris kosong total
        if not nama_instansi:
            continue

        rows_insert.append((
            kategori,
            nama_instansi,
            provinsi,
            kabupaten,
            kecamatan
        ))

    conn, cur = get_connection()

    # ============================
    # BERSIHKAN TABEL (OPSIONAL)
    # ============================
    cur.execute("TRUNCATE TABLE anandam_canvas")

    sql = """
        INSERT INTO anandam_canvas
        (kategori, nama_instansi, provinsi, kabupaten, kecamatan)
        VALUES (%s, %s, %s, %s, %s)
    """

    cur.executemany(sql, rows_insert)
    conn.commit()

    print(f"Data masuk ke anandam_canvas: {len(rows_insert)} baris")

    cur.close()
    conn.close()
    print("ETL anandam_canvas selesai.")

# ================================
# MAIN
# ================================
if __name__ == "__main__":
    etl_anandam_canvas()
