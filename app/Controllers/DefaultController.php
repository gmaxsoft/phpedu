<?php

namespace App\Controllers;

use \Core\View;
use \App\Models\Lang;

class DefaultController
{
	public function notFound(): void
	{
		View::renderTemplate('404.html');
	}

	public function error500(): void
	{
		View::renderTemplate('500.html');
	}

	public static function dayOfWeek()
	{
		$dow = date("w");
		switch ($dow) {
			case 0:
				$html = "udanej niedzieli";
				break;
			case 1:
				$html = "udanego poniedziałku";
				break;
			case 2:
				$html = "udanego wtorku";
				break;
			case 3:
				$html = "udanej środy";
				break;
			case 4:
				$html = "udanego czwartku";
				break;
			case 5:
				$html = "udanego piątku";
				break;
			case 6:
				$html = "udanej soboty";
				break;
			default:
				$html = "udanego dnia";
		}

		return $html;
	}

	public function substrwords($text, $maxchar, $end = '...')
	{
		if (strlen($text) > $maxchar || $text == '') {
			$words = preg_split('/\s/', $text);
			$output = '';
			$i      = 0;
			while (1) {
				$length = strlen($output) + strlen($words[$i]);
				if ($length > $maxchar) {
					break;
				} else {
					$output .= " " . $words[$i];
					++$i;
				}
			}
			$output .= $end;
		} else {
			$output = $text;
		}
		return $output;
	}

	public function getAvailableLangs(int $selectedLangId = 0)
	{
		$languages = Lang::orderBy('created_at', 'asc')->get();
		$languages = $languages->map(function ($lang) use ($selectedLangId) {
			$lang->is_selected = ($lang->lang_id == $selectedLangId);
			return $lang;
		});

		return $languages;
	}

	public function filesUpload()
	{
		if (isset($_FILES)) {
			$file_name = $_FILES['upload']['name'];
			$file_path = 'upload/ckfiles/' . $file_name;
			//$file_extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));

			if (move_uploaded_file($_FILES['upload']['tmp_name'], $file_path)) {
				$data['file'] = $file_name;
				$data['url'] = '/'.$file_path;
				$data['uploaded'] = 1;
			} else {
				$data['uploaded'] = 0;
				$data['error']['message'] = 'Error! File not uploaded';
			}
			echo json_encode($data);
		}
	}

	protected function sendJsonResponse($data, $statusCode = 200)
	{
		header('Content-Type: application/json');
		http_response_code($statusCode); // Ustawia status HTTP
		echo json_encode($data);
		exit();
	}
}
