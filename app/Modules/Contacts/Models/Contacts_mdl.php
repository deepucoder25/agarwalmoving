<?php

namespace Modules\Contacts\Models;

use CodeIgniter\Model;

class Contacts_mdl extends Model
{
    public function bookings(): bool
    {
        $msg = $this->post('message');
        if ($this->post('mtype') !== '') {
            $msg = trim('Service: ' . $this->post('mtype') . '. ' . $msg);
        }

        $row = [
            'name'  => $this->post('name'),
            'email' => $this->post('email'),
            'phone' => $this->post('phone'),
            'mfrom' => $this->post('mfrom'),
            'mto'   => $this->post('mto'),
            'msg'   => $msg,
        ];

        // Insert booking data into the database (Config/Database.php se auto-connect)
        if (!$this->db->table('bookings')->insert($row)) {
            return false;
        }

        $this->notifyAdmin('New Booking Enquiry Received', $row);

        return true;
    }

    /**
     * Contact page form. Saved in the same `bookings` table as the quote forms, so every
     * enquiry shows up in one place in the admin (Bookings). "[Contact page]" marks where it came from.
     */
    public function contact(): bool
    {
        $msg = $this->post('message');
        if ($this->post('service') !== '') {
            $msg = trim('Service: ' . $this->post('service') . '. ' . $msg);
        }

        $row = [
            'name'  => $this->post('name'),
            'email' => $this->post('email'),
            'phone' => $this->post('phone'),
            'msg'   => trim('[Contact page] ' . $msg),
        ];

        if (!$this->db->table('bookings')->insert($row)) {
            return false;
        }

        $this->notifyAdmin('New Contact Enquiry Received', $row);

        return true;
    }

    private function post(string $key): string
    {
        $value = service('request')->getPost($key);

        return is_string($value) ? trim($value) : '';
    }

    /**
     * Admin notification email.
     * app/Config/Email.php me fromEmail, recipients aur SMTP details bharne par chalu hoga.
     */
    private function notifyAdmin(string $subject, array $row): void
    {
        $config = config('Email');
        if ($config->fromEmail === '' || $config->recipients === '') {
            return;
        }

        $body = "<div style='padding:30px;background:#e6e6e6;font-size:18px'>";
        foreach ($row as $label => $value) {
            $body .= esc(ucfirst($label)) . ': <b>' . esc($value) . '</b><br><br>';
        }
        $body .= '</div>';

        $email = service('email');
        $email->setFrom($config->fromEmail, $config->fromName);
        $email->setTo($config->recipients);
        $email->setSubject($subject);
        $email->setMailType('html');
        $email->setMessage($body);

        // Email fail ho to bhi enquiry save rehti hai
        if (!$email->send()) {
            log_message('error', 'Enquiry notification email could not be sent.');
        }
    }
}
