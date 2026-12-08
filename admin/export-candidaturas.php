<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();

$applications = db()->query(
    "SELECT a.reference_code,a.full_name,a.email,a.phone,a.academic_qualification,c.name AS course,a.status,a.created_at
     FROM applications a JOIN courses c ON c.id=a.course_id ORDER BY a.created_at DESC"
)->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="precandidaturas.csv"');
audit_log('export', 'applications', null, ['count' => count($applications)]);

$output = fopen('php://output', 'w');
fprintf($output, "\xEF\xBB\xBF");
fputcsv($output, ['Referência','Nome','Email','Telefone','Qualificação','Curso','Estado','Criada em'], ';');
foreach ($applications as $application) {
    fputcsv($output, [
        $application['reference_code'],
        $application['full_name'],
        $application['email'],
        $application['phone'],
        $application['academic_qualification'],
        $application['course'],
        $application['status'],
        $application['created_at'],
    ], ';');
}
fclose($output);
