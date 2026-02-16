import pymysql
# IMPOR FUNGSI ETL PRICELIST DARI FILE etl_pricelist_lt2.py (NAMA FILE YANG BENAR)
from etl_pricelist_lt2 import etl_pricelist 

# --- SQL QUERIES ---

# 1. Purchase Data Query (8 columns)
# Note: Adjusted to 8 columns (excluding d.war_id) to match a standard anandam_purchase structure.
purchase_query = """
SELECT
    d.doc_date,
    d.doc_no,
    m.code AS code,
    d.par_name,
    dept.code AS dep_code,
    m.code AS item_code,
    m.name AS item_name,
    CASE
        WHEN d.doc_no LIKE '%RB%' THEN -t.qty_def
        ELSE t.qty_def
    END AS qty_def,
    t.price,
    (
        CASE
            WHEN d.doc_no LIKE '%RB%' THEN -t.qty_def
            ELSE t.qty_def
        END * t.price
    ) AS grand_total
FROM
    anandamid.dbtpurchasedoc d
LEFT JOIN
    anandamid.dbtpurchasetrans t ON d.id = t.doc_id
LEFT JOIN
    anandamid.dbmitem m ON t.ite_id = m.id
LEFT JOIN
    anandamid.dbmdepartment dept ON m.dep_id = dept.id
ORDER BY
    d.doc_date ASC, d.id ASC;
"""

# 2. Sales Data Query (10 columns)
sales_query = """
SELECT
    @row := @row + 1 AS id,
    d.doc_date,
    d.doc_no,
    p.code,
    d.par_name,
    t.ite_name,
    CASE
        WHEN d.doc_no LIKE '%RJ%' THEN -t.qty_def
        ELSE t.qty_def
    END AS qty_def,
    t.price,
    (
        CASE
            WHEN d.doc_no LIKE '%RJ%' THEN -t.qty_def
            ELSE t.qty_def
        END * t.price
    ) AS grand_total,
    e.code AS emp_code
FROM anandamid.dbtsalesdoc d
LEFT JOIN anandamid.dbtsalestrans t ON d.id = t.doc_id
LEFT JOIN anandamid.dbmemployee e ON d.emp_id = e.id
LEFT JOIN anandamid.dbmpartner p ON d.par_id = p.id
JOIN (SELECT @row := 0) AS r
ORDER BY d.doc_date ASC, d.id ASC;
"""

# 3. Stock Data Query (5 columns)
stock_query = """
SELECT
    s.item_code,
    s.item_name,
    COALESCE(h.harga_hpp, 0) AS harga_hpp,
    s.final_stock,
    s.warehouse_name,
    -- === YOUR NEW CALCULATED COLUMN ===
    (s.final_stock * COALESCE(h.harga_hpp, 0)) AS grand_total
    -- ==================================
FROM (
    /* === STOCK MOVEMENT SUMMARY === */
    SELECT
        combined.item_code,
        combined.item_name,
        SUM(combined.qty_movement) AS final_stock,
        w.code AS warehouse_name
    FROM (
        /* 1) PURCHASES (BL = in, RB = return to supplier = out) */
        SELECT
            d.war_id,
            COALESCE(m.code, NULLIF(TRIM(t.ite_code),''), TRIM(t.ite_name)) AS item_code,
            COALESCE(m.name, TRIM(t.ite_name)) AS item_name,
            CASE UPPER(LEFT(TRIM(d.doc_no),2))
                WHEN 'BL' THEN COALESCE(t.qty_def,0)
                WHEN 'RB' THEN -COALESCE(t.qty_def,0)
                ELSE 0
            END AS qty_movement
        FROM anandamid.dbtpurchasedoc d
        LEFT JOIN anandamid.dbtpurchasetrans t ON d.id = t.doc_id
        LEFT JOIN anandamid.dbmitem m ON t.ite_id = m.id

        UNION ALL

        /* 2) WAREHOUSE MOVES (II = in, IO = out) */
        SELECT
            d.war_id,
            COALESCE(m.code, NULLIF(TRIM(t.ite_code),''), TRIM(t.ite_name)) AS item_code,
            COALESCE(m.name, TRIM(t.ite_name)) AS item_name,
            CASE UPPER(LEFT(TRIM(d.doc_no),2))
                WHEN 'II' THEN COALESCE(t.qty_def,0)
                WHEN 'IO' THEN -COALESCE(t.qty_def,0)
                ELSE 0
            END AS qty_movement
        FROM anandamid.dbtitemtransferdoc d
        LEFT JOIN anandamid.dbtitemtransfertrans t ON d.id = t.doc_id
        LEFT JOIN anandamid.dbmitem m ON t.ite_id = m.id

        UNION ALL

        /* 3) SALES (JL = out, RJ = return from customer = in) */
        SELECT
            d.war_id,
            COALESCE(m.code, NULLIF(TRIM(t.ite_code),''), TRIM(t.ite_name)) AS item_code,
            COALESCE(m.name, TRIM(t.ite_name)) AS item_name,
            CASE UPPER(LEFT(TRIM(d.doc_no),2))
                WHEN 'JL' THEN -COALESCE(t.qty_def,0)
                WHEN 'RJ' THEN COALESCE(t.qty_def,0)
                ELSE 0
            END AS qty_movement
        FROM anandamid.dbtsalesdoc d
        LEFT JOIN anandamid.dbtsalestrans t ON d.id = t.doc_id
        LEFT JOIN anandamid.dbmitem m ON t.ite_id = m.id
    ) AS combined
    LEFT JOIN anandamid.dbmwarehouse w ON combined.war_id = w.id
    WHERE w.code IS NOT NULL AND TRIM(w.code) <> ''
    GROUP BY w.id, w.code, combined.item_code, combined.item_name
    HAVING SUM(combined.qty_movement) > 0
) AS s

LEFT JOIN (
    /* === HARGA HPP LOOKUP === */
    SELECT
        COALESCE(sd.code, m.code) AS item_code,
        CASE
            WHEN (COALESCE(sd.total_qty_open, 0) - COALESCE(st.total_qty_sold, 0) + COALESCE(pt.total_qty_bought, 0)) > 0
            THEN (
                COALESCE(sd.total_value, 0)
                - (COALESCE(st.total_qty_sold, 0) * COALESCE(sd.avg_cogs_value, 0))
                + COALESCE(pt.total_value_bought, 0)
            ) / NULLIF(
                (COALESCE(sd.total_qty_open, 0) - COALESCE(st.total_qty_sold, 0) + COALESCE(pt.total_qty_bought, 0)),
                0
            )
            ELSE 0
        END AS harga_hpp
    FROM (
        SELECT
            i.id AS ite_id,
            i.code,
            SUM(f.qty_open) AS total_qty_open,
            SUM(f.qty_open * f.cogs_value) / NULLIF(SUM(f.qty_open), 0) AS avg_cogs_value,
            SUM(f.qty_open * f.cogs_value) AS total_value
        FROM anandamid.dbtstockfifo f
        JOIN anandamid.dbmitem i ON f.ite_id = i.id
        WHERE f.qty_open <> 0
        GROUP BY i.id, i.code
    ) AS sd
    LEFT JOIN (
        SELECT
            t.ite_id,
            SUM(t.qty_def) AS total_qty_sold
        FROM anandamid.dbtsalesdoc d
        JOIN anandamid.dbtsalestrans t ON d.id = t.doc_id
        WHERE DATE(d.doc_date) = CURDATE()
        GROUP BY t.ite_id
    ) AS st ON sd.ite_id = st.ite_id
    LEFT JOIN (
        SELECT
            t.ite_id,
            SUM(t.qty_def) AS total_qty_bought,
            SUM(t.qty_def * t.price) AS total_value_bought
        FROM anandamid.dbtpurchasedoc d
        JOIN anandamid.dbtpurchasetrans t ON d.id = t.doc_id
        WHERE DATE(d.doc_date) = CURDATE()
        GROUP BY t.ite_id
    ) AS pt ON sd.ite_id = pt.ite_id
    LEFT JOIN anandamid.dbmitem m ON m.id = COALESCE(sd.ite_id, pt.ite_id)
) AS h ON s.item_code = h.item_code
ORDER BY s.item_name;
"""

# --- MAPPING DATA STRUCTURE ---

# Define the structure for the three ETL jobs
data_jobs = [
    {
        "name": "Stock Data (anandam_stok_gudang)",
        "source_query": stock_query,
        "target_table": "anandam_stok_gudang",
        "insert_template": "INSERT INTO anandam_stok_gudang (item_code, item_name, kategori_nama, harga_hpp, final_stock, warehouse_name, grand_total, kategori_itemcode) VALUES (%s, %s, %s, %s, %s, %s, %s, %s)"
    },
    {
        "name": "Purchase Data (anandam_purchase)",
        "source_query": purchase_query,
        "target_table": "anandam_purchase",
        "insert_template": "INSERT INTO anandam_purchase (doc_date, doc_no, code, par_name, dep_code, item_code, item_name, qty_def, price, grand_total) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s)"
    },
    {
        "name": "Sales Data (anandam_sales)",
        "source_query": sales_query,
        "target_table": "anandam_sales",
        "insert_template": "INSERT INTO anandam_sales (id, doc_date, doc_no, code, par_name, item_name, qty_def, price, grand_total, emp_code) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s)"
    },
]

# ... (Fungsi etl_tkdn dan clean_number tetap sama)
def etl_tkdn(source=None, target_conn=None):
    import gspread
    from datetime import datetime
    from oauth2client.service_account import ServiceAccountCredentials

    print("\n--- Starting ETL for TKDN ---")

    # Google Sheet Setup
    SCOPE = ["https://spreadsheets.google.com/feeds",
             "https://www.googleapis.com/auth/drive"]

    CREDS = ServiceAccountCredentials.from_json_keyfile_name(
        "etl/service_account.json", SCOPE
    )

    gc = gspread.authorize(CREDS)

    SHEET_KEY = "173w5Y8hynv8lOphrsjtCx0tc8CJIQThuLrMIttwtw30"    # ganti sheet key
    SHEET_NAME = "TKDN"

    sh = gc.open_by_key(SHEET_KEY)
    sheet = sh.worksheet(SHEET_NAME)

    rows = sheet.get_all_records()

    cursor = target_conn.cursor()

    # Bersihkan tabel dulu
    cursor.execute("TRUNCATE anandam_tkdn")

    insert_sql = """
        INSERT INTO anandam_tkdn
        (kategori, modal, dealer, principle, tayang, sertifikat_tkdn, persentase,
         no_merek, nama_lengkap, spesifikasi_lengkap, distri, processor, ram, ssd, hdd, vga, layar, os, garansi)
        VALUES (%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s)
    """
    for r in rows:
    # Convert tanggal
        tayang = clean_number(r.get("TAYANG"))

        data = (
            r.get("KATEGORI", ""),
            clean_number(r.get("MODAL")),
            clean_number(r.get("DEALER")),
            clean_number(r.get("PRINCIPLE")),
            clean_number(r.get("TAYANG")),
            r.get("SERTIFIKAT TKDN", ""),
            r.get("PERSENTASE", "") or "",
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

def clean_number(val):
    if val is None:
        return None

    s = str(val).strip()
    if s == "":
        return None

    # Hapus semua titik pemisah ribuan
    s = s.replace(".", "")

    # Hapus koma juga kalau ada (karena tabel kamu integer)
    s = s.replace(",", "")

    # Setelah bersih → harus angka murni
    if s.isdigit():
        return int(s)

    return None

def copy_data(source_conn, target_conn, job_config):
    job_name = job_config["name"]
    source_query = job_config["source_query"]
    target_table = job_config["target_table"]
    insert_template = job_config["insert_template"]

    try:
        print(f"\n--- Starting ETL for {job_name} ---")

        src_cur = source_conn.cursor()
        dst_cur = target_conn.cursor()

        # 1. Fetch source data
        print("1. Fetching data from source...")
        src_cur.execute(source_query)
        rows = src_cur.fetchall()

        row_count = len(rows)
        print(f"   -> Fetched {row_count} rows.")

        if row_count > 0:
            print(f"2. Truncating target table: {target_table}...")
            dst_cur.execute(f"TRUNCATE TABLE {target_table}")

            print(f"3. Inserting {row_count} rows into {target_table}...")

            # === KHUSUS STOCK, tambahkan kategori_nama ===
            if job_name.startswith("Stock"):
                processed_rows = []
                for r in rows:
                    item_code = r[0]
                    item_name = r[1]
                    harga_hpp = r[2]
                    final_stock = r[3]
                    warehouse_name = r[4]
                    grand_total = r[5]

                    kategori_nama = item_name.split(" ")[0].upper() if item_name else ""
                    kategori_itemcode = item_code.split("-")[0].upper() if item_code else ""

                    processed_rows.append((
                        item_code,
                        item_name,
                        kategori_nama,
                        harga_hpp,
                        final_stock,
                        warehouse_name,
                        grand_total,
                        kategori_itemcode
                    ))

                dst_cur.executemany(insert_template, processed_rows)

            else:
                # PURCHASE & SALES → INSERT APA ADANYA
                dst_cur.executemany(insert_template, rows)

            target_conn.commit()
            print(f"   -> Successfully copied {row_count} rows.")
        else:
            print(f"   -> No rows to copy. Skipping...")

        src_cur.close()
        dst_cur.close()

    except pymysql.Error as e:
        print(f"!!! Error during ETL for {job_name}: {e}")
        target_conn.rollback()
        raise


# === MAIN EXECUTION ===

# Database connection parameters
source_params = {
    'host': '192.168.1.246',
    'port': 3307,
    'user': 'root',
    'password': '',
    'database': 'anandamid',
    'charset': 'utf8',
    'use_unicode': True
}

target_params = {
    'host': '192.168.10.90',
    'port': 3306,
    'user': 'apipkalcer',
    'password': 'Letmein99+',
    'database': 'gudang',
    'charset': 'utf8',
    'use_unicode': True
}

source_conn = None
target_conn = None

try:
    # Establish connections
    print("Establishing database connections...")
    source_conn = pymysql.connect(**source_params)
    target_conn = pymysql.connect(**target_params)
    print("Connections established successfully.")

    # 1. Run Core ETL jobs (Stock, Purchase, Sales)
    for job in data_jobs:
        copy_data(source_conn, target_conn, job)

    # 2. RUN PRICELIST ETL
    # Memuat data Price List dari Google Sheet ke tabel anandam_pricelist
    print("\n--- Running Pricelist ETL ---")
    etl_pricelist(target_conn=target_conn) 

    # 3. MERGE PRICELIST TO STOK
    print("\n--- Merging Pricelist data into anandam_stok_gudang ---")

    merge_cur = target_conn.cursor()
    
    # Query UPDATE untuk menggabungkan data Price List (p.spek, p.sebelum, p.sesudah)
    # ke kolom stok (s.pl_spek, s.pl_harga_1, s.pl_harga_2) berdasarkan item_code.
    update_query = """
    UPDATE gudang.anandam_stok_gudang AS s
    JOIN gudang.anandam_pricelist AS p
      ON s.item_code = p.nama -- p.nama adalah kolom Item Code dari Google Sheet
    SET
      s.pl_spek = p.spek,
      s.pl_harga_1 = p.sebelum,
      s.pl_harga_2 = p.sesudah;
    """
    
    merge_cur.execute(update_query)
    target_conn.commit()
    print(f"   -> Merged {merge_cur.rowcount} rows of Pricelist data into anandam_stok_gudang.")
    
    merge_cur.close()
    # ----------------------------------------------------------------

    # 4. RUN TKDN ETL
    print("\n--- Running TKDN ETL ---")
    etl_tkdn(target_conn=target_conn)

    # 5. Final step: Update Last Run Timestamp
    print("\n--- Updating ETL run timestamp (gudang.update_date) ---")

    timestamp_cur = target_conn.cursor()
    timestamp_cur.execute("TRUNCATE TABLE gudang.update_date;")
    timestamp_cur.execute("INSERT INTO gudang.update_date (date_update) VALUES (NOW());")
    target_conn.commit()
    print("   -> Timestamp successfully updated.")

    timestamp_cur.close()
    # ------------------------------------------------

    print("\n--- All ETL processes completed successfully. ---")

except pymysql.Error as e:
    print(f"\nFATAL ERROR: A database connection or operation failed: {e}")

finally:
    # Close connections safely
    if source_conn:
        source_conn.close()
        print("Source connection closed.")
    if target_conn:
        target_conn.close()
        print("Target connection closed.")
