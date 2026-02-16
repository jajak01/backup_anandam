import subprocess
import sys
import os
from datetime import datetime
import warnings

warnings.filterwarnings("ignore", category=FutureWarning)

# ===============================
# BASE DIRECTORY (WINDOWS LOCAL)
# ===============================
BASE_DIR = r"C:\xampp\htdocs\anandam\script_python\SCRIPT PYTHON"

SCRIPTS = [
    "etl_pricelist.py",
    "etl_pricelist_lt2.py"
]

LOG_FILE = os.path.join(BASE_DIR, "cron.log")


def run_script(script_name):
    path = os.path.join(BASE_DIR, script_name)
    print(f"\n=== Running {script_name} ===")

    try:
        result = subprocess.run(
            [sys.executable, path],  # ⬅ PAKAI PYTHON YANG SAMA
            capture_output=True,
            text=True,
            cwd=BASE_DIR             # ⬅ JALAN DARI FOLDER INI
        )

        # Log stdout + stderr
        with open(LOG_FILE, "a", encoding="utf-8") as f:
            f.write(f"\n[{datetime.now()}] {script_name} OUTPUT:\n")
            f.write(result.stdout)
            if result.stderr:
                f.write("\nERRORS:\n")
                f.write(result.stderr)

        # Print to console
        print(result.stdout)
        if result.stderr:
            print("Errors:")
            print(result.stderr)

        if result.returncode == 0:
            print(f"=== {script_name} completed successfully ===")
        else:
            print(f"!!! {script_name} exited with error code {result.returncode}")

    except Exception as e:
        print(f"FATAL ERROR when running {script_name}: {e}")
        with open(LOG_FILE, "a", encoding="utf-8") as f:
            f.write(f"\n[{datetime.now()}] FATAL ERROR running {script_name}: {e}\n")


if __name__ == "__main__":
    print("=== Starting Pricelist ETL Runner (WINDOWS LOCAL) ===")

    for s in SCRIPTS:
        run_script(s)

    print("\n=== All pricelist ETL scripts executed ===\n")
