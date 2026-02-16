import pymysql

db = pymysql.connect(
    host="127.0.0.1",
    user="root",
    password="",
    database="gudang",
    port=3307,
    cursorclass=pymysql.cursors.DictCursor
)

allowed_kode = [
    "PROC", "MB", "VGA", "RAM",
    "HDIN3", "PSU", "CS", "CLR",
    "KB", "LCD", "SSD", "FAN"
]

regex_filter = r"^(" + "|".join(allowed_kode) + ")-"

# 1) Kosongkan tabel rakit dulu
with db.cursor() as cur:
    cur.execute("TRUNCATE TABLE rakit;")
db.commit()
print("[INFO] Tabel rakit dibersihkan.")

# 2) Query dengan JOIN ke anandam_pricelist_komponen (pakai LIKE, %% untuk escape)
select_query = """
SELECT
    SUBSTRING_INDEX(s.item_code, '-', 1) AS kode,
    s.item_code,
    s.item_name,
    s.final_stock AS stok,
    s.harga_hpp,
    k.harga AS harga_pricelist
FROM anandam_stok_gudang s
LEFT JOIN anandam_pricelist_komponen k
    ON k.nama LIKE CONCAT('%%', s.item_name, '%%')
    OR s.item_name LIKE CONCAT('%%', k.nama, '%%')
WHERE s.item_code REGEXP %s
AND s.final_stock > 0;
"""

# 3) Ambil data
with db.cursor() as cur:
    cur.execute(select_query, (regex_filter,))
    stok_data = cur.fetchall()

print(f"[INFO] Ditemukan {len(stok_data)} item.\n")

# (Opsional) tampilkan beberapa contoh yang matched / unmatched
matched = [i for i in stok_data if i.get("harga_pricelist") is not None]
unmatched = [i for i in stok_data if i.get("harga_pricelist") is None]
print(f"[INFO] Matched: {len(matched)}, Unmatched: {len(unmatched)}")
if len(matched) > 0:
    print("[EX] contoh matched:", matched[:3])
if len(unmatched) > 0:
    print("[EX] contoh unmatched:", unmatched[:3])

# 4) Insert ke tabel rakit (termasuk harga_pricelist)
insert_count = 0
with db.cursor() as cur:
    for item in stok_data:
        cur.execute("""
            INSERT INTO rakit (kode, item_code, item_name, stok, harga_hpp, harga_pricelist)
            VALUES (%s, %s, %s, %s, %s, %s)
        """, (
            item["kode"],
            item["item_code"],
            item["item_name"],
            item["stok"],
            item["harga_hpp"],
            item["harga_pricelist"]  # None kalau nggak match
        ))
        insert_count += 1

db.commit()
db.close()

print("===== SYNC SELESAI =====")
print(f"Inserted : {insert_count} item")
print("========================\n")
