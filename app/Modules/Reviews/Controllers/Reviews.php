<?php

namespace Modules\Reviews\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;
use Modules\Reviews\Models\Reviews_mdl;

class Reviews extends BaseController
{
    public function index(): string
    {
        $star = $this->request->getGet('star');
        $starFilter = (is_string($star) && preg_match('/^[1-5]$/', $star)) ? (int) $star : null;
        $offset = max(0, (int) $this->request->getGet('per_page'));
        $perPage = 9;

        $reviewsMdl = new Reviews_mdl();
        $totalRows = $reviewsMdl->count_reviews($starFilter);
        $reviews = $reviewsMdl->get_reviews($perPage, $offset, $starFilter);

        $company = $this->comp['company3'] ?? '';
        $data['title']       = "Customer Reviews & Ratings | " . $company;
        $data['description'] = "Detailed feedback and ratings from our satisfied clients. Read genuine reviews about our moving services at " . $company . ".";
        $data['page']        = 'reviews';
        $data['module']      = 'reviews';
        $data['reviews']     = $reviews;
        $data['total_rows']  = $totalRows;
        $data['per_page']    = $perPage;
        $data['offset']      = $offset;
        $data['star_filter'] = $starFilter;
        $data['view_file']   = 'Modules\Reviews\Views\reviews';

        return Template::layout2($data);
    }

    public function submit()
    {
        if (!$this->request->is('post')) {
            return redirect()->to(site_url('reviews'));
        }

        $input = static fn (?string $value): string => trim((string) $value);
        $post  = array_filter($this->request->getPost(), 'is_string');

        $data = [
            'name'   => $input($post['name'] ?? ''),
            'email'  => $input($post['email'] ?? ''),
            'city'   => $input($post['city'] ?? ($post['title'] ?? '')),
            'review' => $input($post['review'] ?? ($post['desc'] ?? '')),
        ];
        $stars = (int) ($post['rating'] ?? ($post['stars'] ?? 5));
        if ($stars < 1 || $stars > 5) {
            $stars = 5;
        }

        $isValid = $this->validateData($data, [
            'name'   => ['label' => 'Name', 'rules' => 'required|max_length[100]'],
            'email'  => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]'],
            'city'   => ['label' => 'City', 'rules' => 'permit_empty|max_length[100]'],
            'review' => ['label' => 'Review', 'rules' => 'required|max_length[2000]'],
        ]);
        if (!$isValid) {
            return $this->reply('error', implode(' ', $this->validator->getErrors()));
        }

        $db = \Config\Database::connect();
        if ($db->table('reviews')->where('email', $data['email'])->countAllResults() > 0) {
            return $this->reply('error', 'You have already submitted a review with this email address.');
        }

        // Optional photos: sirf asli images (file ke content se check), naam hum khud dete hain
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        $photos     = array_filter(
            $this->request->getFileMultiple('review_images') ?? [],
            static fn ($file) => $file->getError() !== UPLOAD_ERR_NO_FILE
        );

        if (count($photos) > 5) {
            return $this->reply('error', 'You can upload a maximum of 5 photos.');
        }
        foreach ($photos as $photo) {
            if (!$photo->isValid() || !isset($extensions[$photo->getMimeType()])
                || $photo->getSize() > 2 * 1024 * 1024 || @getimagesize($photo->getTempName()) === false) {
                return $this->reply('error', 'Photos must be JPG, PNG, WEBP or GIF images of 2 MB or less.');
            }
        }

        $uploaded = [];
        foreach ($photos as $photo) {
            $newName = bin2hex(random_bytes(8)) . '.' . $extensions[$photo->getMimeType()];
            $photo->move(FCPATH . 'assets/uploads/reviewimg', $newName);
            $uploaded[] = 'assets/uploads/reviewimg/' . $newName;
        }

        (new Reviews_mdl())->insert_review([
            'b_id'        => 0,
            'name'        => $data['name'],
            'email'       => $data['email'],
            'r_title'     => $data['city'],
            'city'        => $data['city'],
            'r_desc'      => $data['review'],
            'r_img'       => implode(',', $uploaded),
            'stars'       => $stars,
            'views'       => 0,
            'status'      => 1, // 1 = turant dikhega, 0 = admin approve karega
            'posted_date' => date('Y-m-d H:i:s'),
        ]);

        return $this->reply('success', 'Thank you! Your review has been submitted successfully.', [
            'name'   => $data['name'],
            'email'  => $data['email'],
            'city'   => $data['city'],
            'r_desc' => $data['review'],
            'stars'  => $stars,
        ]);
    }

    /** AJAX request ko JSON, normal request ko redirect */
    private function reply(string $status, string $message, ?array $review = null)
    {
        if ($this->request->isAJAX() || $this->request->getPost('ajax') === '1') {
            return $this->response->setJSON(array_filter([
                'status'  => $status,
                'message' => $message,
                'review'  => $review,
            ]));
        }

        session()->setFlashdata($status, $message);

        return redirect()->to(site_url('reviews'));
    }

    public function single($id = 0): string
    {
        $db = \Config\Database::connect();
        $review = $db->table('reviews')
            ->where('r_id', (int) $id)
            ->where('status', 1)
            ->get()
            ->getRow();

        if (!$review) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $company = $this->comp['company3'] ?? '';
        $data['title']       = "Customer Review - " . $review->name . " | " . $company;
        $data['description'] = mb_substr(strip_tags($review->r_desc), 0, 160);
        $data['page']        = 'single-review';
        $data['module']      = 'reviews';
        $data['review']      = $review;
        $data['view_file']   = 'Modules\Reviews\Views\single_review';

        return Template::layout2($data);
    }
}
