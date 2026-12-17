<?php

/**
 * CI3 style "upload", "image_lib" aur "form_validation" libraries (CI4 admin ke liye).
 */

class CI3_Upload_Bridge
{
    /** Sirf yahi file types allow hain, chahe controller kuch bhi maange. */
    private const MIME_MAP = [
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'jfif' => ['image/jpeg'],
        'png'  => ['image/png'],
        'gif'  => ['image/gif'],
        'webp' => ['image/webp'],
        'ico'  => ['image/vnd.microsoft.icon', 'image/x-icon'],
    ];

    private const MAX_BYTES = 5242880; // 5 MB

    private array $config = [];
    private array $data = [];
    private string $error = '';

    public function __construct(array $config = [])
    {
        $this->initialize($config);
    }

    public function initialize(array $config = [])
    {
        $this->config = $config;
        $this->data   = [];
        $this->error  = '';

        return $this;
    }

    public function do_upload(string $field = 'userfile'): bool
    {
        $this->error = '';
        $file = $_FILES[$field] ?? null;

        if (!$file || !is_string($file['name']) || $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return $this->fail('No file was uploaded, or the file is larger than the server limit.');
        }

        if ($file['size'] > self::MAX_BYTES) {
            return $this->fail('The file must be 5 MB or smaller.');
        }

        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = array_map('strtolower', explode('|', $this->config['allowed_types'] ?? 'gif|jpg|jpeg|png|webp'));
        $mime    = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

        if (!in_array($ext, $allowed, true) || !isset(self::MIME_MAP[$ext]) || !in_array($mime, self::MIME_MAP[$ext], true)) {
            return $this->fail('This file type is not allowed.');
        }

        $size = @getimagesize($file['tmp_name']);
        if ($size === false) {
            return $this->fail('The file is not a valid image.');
        }

        if (!empty($this->config['min_width']) && $size[0] < $this->config['min_width']) {
            return $this->fail('The image must be at least ' . (int) $this->config['min_width'] . ' px wide.');
        }

        $dir = rtrim($this->config['upload_path'] ?? './assets/temp', '/\\') . '/';
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
            return $this->fail('The upload folder could not be created.');
        }

        $requested = (string) ($this->config['file_name'] ?? '');
        if ($requested !== '' && isset(self::MIME_MAP[strtolower(pathinfo($requested, PATHINFO_EXTENSION))])) {
            $base = pathinfo($requested, PATHINFO_FILENAME);
            $ext  = strtolower(pathinfo($requested, PATHINFO_EXTENSION));
        } else {
            $base = $requested !== '' ? $requested : pathinfo($file['name'], PATHINFO_FILENAME);
        }

        $base = trim(preg_replace('/[^A-Za-z0-9_-]+/', '_', $base), '_') ?: bin2hex(random_bytes(6));
        $base = substr($base, 0, 80);
        $name = "{$base}.{$ext}";

        if (empty($this->config['overwrite'])) {
            for ($i = 1; file_exists($dir . $name); $i++) {
                $name = "{$base}_{$i}.{$ext}";
            }
        }

        if (!move_uploaded_file($file['tmp_name'], $dir . $name)) {
            return $this->fail('The file could not be saved.');
        }

        $this->data = [
            'file_name'    => $name,
            'full_path'    => $dir . $name,
            'image_width'  => $size[0],
            'image_height' => $size[1],
        ];

        return true;
    }

    public function data(): array
    {
        return $this->data;
    }

    public function display_errors(string $open = '<p>', string $close = '</p>'): string
    {
        return $this->error === '' ? '' : $open . $this->error . $close;
    }

    private function fail(string $message): bool
    {
        $this->error = $message;

        return false;
    }
}

class CI3_Image_Lib_Bridge
{
    private array $config = [];
    private string $error = '';

    public function __construct(array $config = [])
    {
        $this->initialize($config);
    }

    public function initialize(array $config = [])
    {
        $this->config = $config;
        $this->error  = '';

        return $this;
    }

    public function clear()
    {
        return $this->initialize();
    }

    /** source_image ko resize karke new_image (folder ya file) me save karta hai. Image kabhi badi nahi ki jaati. */
    public function resize(): bool
    {
        $source = (string) ($this->config['source_image'] ?? '');
        $info   = is_file($source) ? @getimagesize($source) : false;
        if ($info === false) {
            return $this->fail('Source image was not found.');
        }

        $target = (string) ($this->config['new_image'] ?? $source);
        if (str_ends_with($target, '/') || is_dir($target)) {
            $target = rtrim($target, '/') . '/' . basename($source);
        }
        if (!is_dir(dirname($target)) && !mkdir(dirname($target), 0755, true)) {
            return $this->fail('Image folder could not be created.');
        }

        [$width, $height, $type] = $info;
        $maxW  = (int) ($this->config['width'] ?? 0);
        $maxH  = (int) ($this->config['height'] ?? 0);
        $ratio = min(1, $maxW > 0 ? $maxW / $width : 1, $maxH > 0 ? $maxH / $height : 1);

        $loaders = [
            IMAGETYPE_JPEG => ['imagecreatefromjpeg', 'imagejpeg'],
            IMAGETYPE_PNG  => ['imagecreatefrompng', 'imagepng'],
            IMAGETYPE_GIF  => ['imagecreatefromgif', 'imagegif'],
            IMAGETYPE_WEBP => ['imagecreatefromwebp', 'imagewebp'],
        ];

        // Chhoti image, GIF (animation) ya GD na ho to seedha copy
        if ($ratio >= 1 || $type === IMAGETYPE_GIF || !isset($loaders[$type]) || !function_exists($loaders[$type][0])) {
            if ($source !== $target && !copy($source, $target)) {
                return $this->fail('Image could not be saved.');
            }

            return true;
        }

        [$load, $save] = $loaders[$type];
        $image = @$load($source);
        if (!$image) {
            return $this->fail('Image could not be read.');
        }

        $newW   = max(1, (int) round($width * $ratio));
        $newH   = max(1, (int) round($height * $ratio));
        $canvas = imagecreatetruecolor($newW, $newH);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $newW, $newH, $width, $height);

        return $save($canvas, $target) ? true : $this->fail('Image could not be saved.');
    }

    public function display_errors(string $open = '<p>', string $close = '</p>'): string
    {
        return $this->error === '' ? '' : $open . $this->error . $close;
    }

    private function fail(string $message): bool
    {
        $this->error = $message;

        return false;
    }
}

class CI3_Form_Validation_Bridge
{
    private array $rules = [];
    private static array $errors = [];

    public function set_rules($field, $label = '', $rules = '')
    {
        $this->rules[$field] = [$label ?: $field, array_filter(explode('|', (string) $rules))];

        return $this;
    }

    public function run(): bool
    {
        self::$errors = [];
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return false;
        }

        foreach ($this->rules as $field => [$label, $rules]) {
            $value = $_POST[$field] ?? '';
            if (!is_string($value)) {
                self::$errors[] = "The {$label} field is invalid.";
                continue;
            }
            if (in_array('trim', $rules, true)) {
                $value = trim($value);
                if (isset($_POST[$field])) {
                    $_POST[$field] = $value;
                }
            }

            foreach ($rules as $rule) {
                $param = null;
                if (preg_match('/^(\w+)\[(.*)\]$/', $rule, $m)) {
                    [, $rule, $param] = $m;
                }
                // Khaali optional field par baaki rules lagu nahi hote
                if ($value === '' && $rule !== 'required' && $rule !== 'matches') {
                    continue;
                }

                $message = match ($rule) {
                    'required'    => $value === '' ? "The {$label} field is required." : null,
                    'min_length'  => mb_strlen($value) < (int) $param ? "The {$label} field must be at least {$param} characters." : null,
                    'max_length'  => mb_strlen($value) > (int) $param ? "The {$label} field cannot exceed {$param} characters." : null,
                    'matches'     => $value !== ($_POST[$param] ?? null) ? "The {$label} field does not match." : null,
                    'numeric'     => !is_numeric($value) ? "The {$label} field must contain only numbers." : null,
                    'valid_email' => filter_var($value, FILTER_VALIDATE_EMAIL) === false ? "The {$label} field must be a valid email." : null,
                    default       => null,
                };

                if ($message !== null) {
                    self::$errors[] = $message;
                    break;
                }
            }
        }

        return self::$errors === [];
    }

    public static function errorString(): string
    {
        return implode('', array_map(static fn ($e) => '<p>' . esc($e) . '</p>', self::$errors));
    }
}
