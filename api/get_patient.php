<?php

require_once 'C:/xampp/htdocs/emr_webapp/config.php';
requireLogin();
header ('Content-Type: application/json');

$patient_db_id = (int) ($_GET['id'] ?? 0);
if (!$patient_db_id) jsonResponse(false, 'Invalid Patient ID.');

$allowed_sort = ['uploaded_at', 'file_name', 'file_type', 'exam_date', 'exam_type'];
$sort  = in_array($_GET['sort'] ?? '', $allowed_sort) ? $_GET['sort'] : 'uploaded_at';
$order = strtolower($_GET['order'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';

$db=getDB();

$stmt = $db->prepare(
    'SELECT id, patient_id, full_name, gender, age, height_cm, weight_kg,
     blood_pressure, blood_type, department, medical_history
     FROM patients WHERE id = ?'
);
$stmt->execute([$patient_db_id]);
$patient = $stmt->fetch();

if (!$patient) jsonResponse(false, 'Patient not Found.');

$fstmt = $db->prepare(
    "SELECT id, file_name, file_type, uploaded_at, exam_type, exam_date
     FROM medical_files
     WHERE patient_id = ?
     ORDER BY {$sort} {$order}"
);
$fstmt->execute([$patient_db_id]);
$files = $fstmt->fetchAll();

foreach ($files as &$f) {
    $f['uploaded_at'] = date('Y-m-d H:i', strtotime($f['uploaded_at']));
    $f['exam_date']    = $f['exam_date'] ? date('Y-m-d', strtotime($f['exam_date'])) : null;
    $f['view_url'] = "../api/view_file.php?id={$f['id']}";
    $f['download_url'] = "../api/view_file.php?id={$f['id']}&download=1";
}

jsonResponse(true, 'OK', ['patient'=> $patient, 'files'=> $files]);