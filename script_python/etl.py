import pymysql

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
    anandamid26.dbtpurchasedoc d
LEFT JOIN
    anandamid26.dbtpurchasetrans t ON d.id = t.doc_id
LEFT JOIN
    anandamid26.dbmitem m ON t.ite_id = m.id
LEFT JOIN
    anandamid26.dbmdepartment dept ON m.dep_id = dept.id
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
FROM anandamid26.dbtsalesdoc d
LEFT JOIN anandamid26.dbtsalestrans t ON d.id = t.doc_id
LEFT JOIN anandamid26.dbmemployee e ON d.emp_id = e.id
LEFT JOIN anandamid26.dbmpartner p ON d.par_id = p.id
JOIN (SELECT @row := 0) AS r
ORDER BY d.doc_date ASC, d.id ASC;
"""

# 3. Stock Data Query (5 columns)
stock_query = """
SELECT
    s.item_code,
    s.item_name,
    COALESCE(h.price_avg, 0) AS harga_hpp,
    s.final_stock,
    s.warehouse_name,
    (s.final_stock * COALESCE(h.price_avg, 0)) AS grand_total
FROM (
    /* === STOCK MOVEMENT SUMMARY === */
    SELECT
        combined.item_code,
        combined.item_name,
        SUM(combined.qty_movement) AS final_stock,
        w.name AS warehouse_name
    FROM (
        /* 1) PURCHASES (BL = in, RB = out) */
        SELECT
            d.war_id,
            COALESCE(m.code, NULLIF(TRIM(t.ite_code),''), TRIM(t.ite_name)) AS item_code,
            COALESCE(m.name, TRIM(t.ite_name)) AS item_name,
            CASE UPPER(LEFT(TRIM(d.doc_no),2))
                WHEN 'BL' THEN COALESCE(t.qty_def,0)
                WHEN 'RB' THEN -COALESCE(t.qty_def,0)
                ELSE 0
            END AS qty_movement
        FROM anandamid26.dbtpurchasedoc d
        LEFT JOIN anandamid26.dbtpurchasetrans t ON d.id = t.doc_id
        LEFT JOIN anandamid26.dbmitem m ON t.ite_id = m.id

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
        FROM anandamid26.dbtitemtransferdoc d
        LEFT JOIN anandamid26.dbtitemtransfertrans t ON d.id = t.doc_id
        LEFT JOIN anandamid26.dbmitem m ON t.ite_id = m.id

        UNION ALL

        /* 3) SALES (JL = out, RJ = in) */
        SELECT
            d.war_id,
            COALESCE(m.code, NULLIF(TRIM(t.ite_code),''), TRIM(t.ite_name)) AS item_code,
            COALESCE(m.name, TRIM(t.ite_name)) AS item_name,
            CASE UPPER(LEFT(TRIM(d.doc_no),2))
                WHEN 'JL' THEN -COALESCE(t.qty_def,0)
                WHEN 'RJ' THEN COALESCE(t.qty_def,0)
                ELSE 0
            END AS qty_movement
        FROM anandamid26.dbtsalesdoc d
        LEFT JOIN anandamid26.dbtsalestrans t ON d.id = t.doc_id
        LEFT JOIN anandamid26.dbmitem m ON t.ite_id = m.id
    ) AS combined
    LEFT JOIN anandamid26.dbmwarehouse w ON combined.war_id = w.id
    WHERE w.name IS NOT NULL
      AND TRIM(w.name) <> ''
    GROUP BY
        w.id,
        w.name,
        combined.item_code,
        combined.item_name
    HAVING SUM(combined.qty_movement) > 0
) AS s

LEFT JOIN (
    /* === TAKE LATEST price_avg AS HPP === */
    SELECT
        i.code AS item_code,
        sa.price_avg
    FROM anandamid26.dbtstockavg sa
    JOIN anandamid26.dbmitem i ON sa.ite_id = i.id
    JOIN (
        SELECT
            ite_id,
            MAX(id) AS max_id
        FROM anandamid26.dbtstockavg
        GROUP BY ite_id
    ) last_sa
        ON sa.ite_id = last_sa.ite_id
       AND sa.id = last_sa.max_id
) AS h
    ON s.item_code = h.item_code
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
    'database': 'anandamid26',
    'charset': 'utf8',
    'use_unicode': True
}

target_params = {
    'host': '127.0.0.1',
    'port': 3307,
    'user': 'root',
    'password': '',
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

    # Run all ETL jobs sequentially
    for job in data_jobs:
        copy_data(source_conn, target_conn, job)

    # --- 4. Final step: Update Last Run Timestamp ---
    print("\n--- 4. Updating ETL run timestamp (gudang.update_date) ---")

    # Get a fresh cursor for the final operation on the target database
    timestamp_cur = target_conn.cursor()

    # Truncate and Insert the current timestamp
    timestamp_cur.execute("TRUNCATE TABLE gudang.update_date;")
    timestamp_cur.execute("INSERT INTO gudang.update_date (date_update) VALUES (NOW());")

    # Commit the timestamp update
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
