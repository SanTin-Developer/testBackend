<?php
namespace App\Config;

use Dotenv\Dotenv;
use Cloudinary\Cloudinary;

class CloudinaryConfig {
    public Cloudinary $cloudinary;

    public function __construct() {
        $root = dirname(__DIR__);

        if (file_exists($root . DIRECTORY_SEPARATOR . '.env')) {
            $dotenv = Dotenv::createImmutable($root);
            $dotenv->load();
        } else {
            throw new \Exception('.env file not found in ' . $root);
        }

        if (empty($_ENV['CLOUDINARY_CLOUD_NAME']) || empty($_ENV['CLOUDINARY_API_KEY']) || empty($_ENV['CLOUDINARY_API_SECRET'])) {
            throw new \Exception('Cloudinary credentials not set in .env');
        }

        $this->cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => $_ENV['CLOUDINARY_CLOUD_NAME'],
                'api_key'    => $_ENV['CLOUDINARY_API_KEY'],
                'api_secret' => $_ENV['CLOUDINARY_API_SECRET'],
            ],
            'folder' => $_ENV['CLOUDINARY_FOLDER_NAME'] ?? '' // optional folder
        ]);
    }
}
