<?php
 return[
    'temporary_file_upload' => [
    // ...
    'rules' => 'file|mimes:jpg,png,webp,mp3|max:1000000', // (100MB max, and only accept PNGs, JPEGs, and PDFs)
],
 ];