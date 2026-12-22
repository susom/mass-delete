<?php
namespace Stanford\MassDelete;
/** @var MassDelete $module */

header('Content-Type: application/json; charset=UTF-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
	http_response_code(405);
	header('Allow: POST');
	echo json_encode(array('error' => 'Method Not Allowed'));
	exit();
}

$module->validateUserRights();
$module->setGroupId();

if ($module->canDelete) {
	if (($_POST['type'] ?? $_GET['type'] ?? '') === 'triggerFetchRecords') {
		$arm_id = null;
		if (isset($_POST['arm_id']) && $_POST['arm_id'] !== '') {
			$validated_arm = filter_var($_POST['arm_id'], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
			if ($validated_arm === false) {
				http_response_code(400);
				echo json_encode(array('error' => 'Invalid arm_id'));
				exit();
			}
			$arm_id = $validated_arm;
		}
		// Never trust client-supplied $_POST['group_id']; always enforce caller's actual DAG.
		$module->fetchRecords($arm_id, $module->group_id);
	}
}
