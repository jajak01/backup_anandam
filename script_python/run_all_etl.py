import subprocess
import os
from concurrent.futures import ThreadPoolExecutor, as_completed
from datetime import datetime

# ===============================
# BASE DIRECTORY (WINDOWS LOCAL)
# ===============================
BASE_DIR = r"C:\xampp\htdocs\anandam\script_python"
LOG_FILE = os.path.join(BASE_DIR, "cron.log")

# Script ETL yang boleh paralel
ETL_SCRIPTS = [
    "etl.py",
    "etl_pricelist.py",
    "etl_pricelist_lt2.py",
    "etl_tkdn.py",
]

# Script yang harus dijalankan TERAKHIR (serial)
FINAL_SCRIPTS = [
    "modal_final.py",
    "rakit.py",
    "canvas.py",
]


def run_script(script):
    path = os.path.join(BASE_DIR, script)
    print(f"[RUN] {script}")

    result = subprocess.run(
        ["python", path],   # ⬅ WINDOWS pakai python
        capture_output=True,
        text=True,
        cwd=BASE_DIR        # ⬅ pastikan jalan dari folder ini
    )

    # log
    with open(LOG_FILE, "a", encoding="utf-8") as f:
        f.write(f"\n[{datetime.now()}] {script} OUTPUT:\n{result.stdout}")
        if result.stderr:
            f.write("\nERRORS:\n" + result.stderr)

    return script, result.returncode, result.stderr


if __name__ == "__main__":
    print("=== RUNNING ETL IN PARALLEL (LOCAL WINDOWS) ===")

    # 1) Jalankan semua ETL paralel
    with ThreadPoolExecutor(max_workers=4) as executor:
        futures = {executor.submit(run_script, s): s for s in ETL_SCRIPTS}

        for future in as_completed(futures):
            script = futures[future]
            try:
                name, code, err = future.result()
                status = "OK" if code == 0 else "ERROR"
                print(f"[{status}] {name}")
            except Exception as e:
                print(f"[FATAL] {script}: {e}")

    print("\n=== ALL ETL FINISHED ===")
    print("=== RUNNING FINAL SCRIPTS (SERIAL) ===")

    # 2) Jalankan modal_final.py lalu rakit.py
    for script in FINAL_SCRIPTS:
        name, code, err = run_script(script)

        if code == 0:
            print(f"[OK] {script} selesai.")
        else:
            print(f"[ERROR] {script} gagal.")
            break  # stop kalau ada yang gagal

    print("\n=== ALL DONE ===")
