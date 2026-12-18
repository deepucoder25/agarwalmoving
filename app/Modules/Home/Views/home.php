<!-- Home Page (widgets assembly) -->
<?= view('Modules\Home\Views\service_widget', ['services' => $services]) ?>
<?= view('Modules\Home\Views\about_widget', ['company3' => $company3 ?? '', 'startYear' => $startYear ?? '', 'experience' => $experience ?? '', 'services' => $services]) ?>
<?= view('Modules\Home\Views\process_widget') ?>
<?= view('Modules\Home\Views\why_choose_widget') ?>
<?= view('Modules\Home\Views\pricing_widget') ?>
<?= view('Modules\Home\Views\reviews_widget', ['reviews' => $reviews ?? []]) ?>
<?= view('Modules\Home\Views\faqs_widget', ['phone' => $phone ?? '']) ?>
