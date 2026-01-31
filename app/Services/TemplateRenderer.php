<?php

namespace App\Services;

class TemplateRenderer
{
  /**
   * Render template dengan placeholder seperti {{nama_produk}}, {{harga}}, dll.
   *
   * @param  string  $template
   * @param  array   $data  contoh: ['nama_produk' => 'Kaos', 'harga' => '100.000']
   * @return string
   */
  public function render(string $template, array $data): string
  {
    foreach ($data as $key => $value) {
      $template = str_replace('{{' . $key . '}}', $value, $template);
    }

    return $template;
  }
}
