<?php
/**
 * CRUD Logger - Mencatat semua aktivitas CRUD ke database
 */

function logCrudActivity($conn, $actionType, $tableName, $recordId, $description, $oldData = null, $newData = null) {
    $oldDataJson = $oldData ? json_encode($oldData, JSON_UNESCAPED_UNICODE) : null;
    $newDataJson = $newData ? json_encode($newData, JSON_UNESCAPED_UNICODE) : null;
    
    $actionType = $conn->real_escape_string($actionType);
    $tableName = $conn->real_escape_string($tableName);
    $recordId = (int)$recordId;
    $description = $conn->real_escape_string($description);
    
    $sql = "INSERT INTO crud_history (action_type, table_name, record_id, description, old_data, new_data) 
            VALUES ('$actionType', '$tableName', $recordId, '$description', " . 
            ($oldDataJson ? "'" . $conn->real_escape_string($oldDataJson) . "'" : "NULL") . ", " .
            ($newDataJson ? "'" . $conn->real_escape_string($newDataJson) . "'" : "NULL") . ")";
    
    return $conn->query($sql);
}

function getUnreadNotificationCount($conn) {
    $sql = "SELECT COUNT(*) as count FROM crud_history WHERE DATE(created_at) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
    $result = $conn->query($sql);
    
    if ($result && $row = $result->fetch_assoc()) {
        return $row['count'];
    }
    
    return 0;
}
?>
