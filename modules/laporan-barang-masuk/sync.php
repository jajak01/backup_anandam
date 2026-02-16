<?php
header('Content-Type: application/json');

// Remote connection (source)
$remote = new mysqli("192.168.1.246", "root", "", "anandamid", 3307);
if ($remote->connect_error) {
  echo json_encode(["status" => "error", "message" => "Remote connection failed: " . $remote->connect_error]);
  exit;
}

// Local connection (destination)
$local = new mysqli("127.0.0.1", "root", "", "gudang", 3307);
if ($local->connect_error) {
  echo json_encode(["status" => "error", "message" => "Local connection failed: " . $local->connect_error]);
  exit;
}

$remote->set_charset("utf8");
$local->set_charset("utf8");

$query = "
SELECT
    combined.item_code,
    combined.item_name,
    SUM(combined.qty_movement) AS final_stock,
    w.name AS warehouse_name
FROM (
    SELECT d.war_id,
           COALESCE(m.code, NULLIF(TRIM(t.ite_code),''), TRIM(t.ite_name)) AS item_code,
           COALESCE(m.name, TRIM(t.ite_name)) AS item_name,
           CASE UPPER(LEFT(TRIM(d.doc_no),2))
               WHEN 'BL' THEN COALESCE(t.qty_def,0)
               WHEN 'RB' THEN -COALESCE(t.qty_def,0)
               ELSE 0
           END AS qty_movement
    FROM dbtpurchasedoc d
    LEFT JOIN dbtpurchasetrans t ON d.id = t.doc_id
    LEFT JOIN dbmitem m ON t.ite_id = m.id

    UNION ALL

    SELECT d.war_id,
           COALESCE(m.code, NULLIF(TRIM(t.ite_code),''), TRIM(t.ite_name)),
           COALESCE(m.name, TRIM(t.ite_name)),
           CASE UPPER(LEFT(TRIM(d.doc_no),2))
               WHEN 'II' THEN COALESCE(t.qty_def,0)
               WHEN 'IO' THEN -COALESCE(t.qty_def,0)
               ELSE 0
           END
    FROM dbtitemtransferdoc d
    LEFT JOIN dbtitemtransfertrans t ON d.id = t.doc_id
    LEFT JOIN dbmitem m ON t.ite_id = m.id

    UNION ALL

    SELECT d.war_id,
           COALESCE(m.code, NULLIF(TRIM(t.ite_code),''), TRIM(t.ite_name)),
           COALESCE(m.name, TRIM(t.ite_name)),
           CASE UPPER(LEFT(TRIM(d.doc_no),2))
               WHEN 'JL' THEN -COALESCE(t.qty_def,0)
               WHEN 'RJ' THEN COALESCE(t.qty_def,0)
               ELSE 0
           END
    FROM dbtsalesdoc d
    LEFT JOIN dbtsalestrans t ON d.id = t.doc_id
    LEFT JOIN dbmitem m ON t.ite_id = m.id
) AS combined
LEFT JOIN dbmwarehouse w ON combined.war_id = w.id
GROUP BY w.id, w.name, combined.item_code, combined.item_name
";

$result = $remote->query($query);
if (!$result) {
  echo json_encode(["status" => "error", "message" => $remote->error]);
  exit;
}

// Create local table if not exists
$local->query("CREATE TABLE IF NOT EXISTS final_stock (
  item_code VARCHAR(255),
  item_name VARCHAR(255),
  final_stock DECIMAL(18,2),
  warehouse_name VARCHAR(255)
)");

// Clear old data
$local->query("TRUNCATE TABLE final_stock");

$stmt = $local->prepare("INSERT INTO final_stock (item_code, item_name, final_stock, warehouse_name) VALUES (?, ?, ?, ?)");
while ($row = $result->fetch_assoc()) {
  $stmt->bind_param("ssds", $row['item_code'], $row['item_name'], $row['final_stock'], $row['warehouse_name']);
  $stmt->execute();
}

echo json_encode(["status" => "success", "rows" => $result->num_rows]);

$remote->close();
$local->close();
?>
