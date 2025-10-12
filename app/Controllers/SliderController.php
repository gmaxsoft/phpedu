<?php

namespace App\Controllers;

use \Core\View;
use \App\Controllers\AuthController;
use \App\Models\Slider;
use \App\Models\SliderFiles;
use \App\Models\SliderConfig;
use Spatie\Image\Image;

/**
 * SliderController
 *
 */
class SliderController extends DefaultController
{
    /**
     * Show the index page
     *
     * @return void
     */
    public function index(): void
    {
        $current_lang = $_ENV['DEFAULT_BLOCK_LANG'];
        $available_langs = $this->getAvailableLangs($current_lang);

        $config = SliderConfig::find(1);

        if (AuthController::isLoggedIn() === false) {
            View::renderTemplate('Home/index.html');
        } else {
            View::renderTemplate('Slider/index.html', ['available_langs' => $available_langs, 'current_lang' => $current_lang, 'slider_width' => $config->slider_width, 'slider_height' => $config->slider_height, 'slider_quality' => $config->slider_quality, 'slider_format' => $config->slider_format]);
        }
    }

    public function edit($id): void
    {
        // 1. Pobranie slajdu z bazy danych
        $slider = Slider::find($id);

        $current_lang = $_ENV['DEFAULT_BLOCK_LANG'];
        $available_langs = $this->getAvailableLangs($current_lang);

        // 2. Renderowanie widoku edycji bloku statycznego
        View::renderTemplate('Slider/edit.html', ['slider_id' => $slider->slider_id, 'slider_identifier' => $slider->slider_identifier, 'slider_title' => $slider->slider_title, 'slider_description' => $slider->slider_description, 'slider_url' => $slider->slider_url, 'slider_lang' => $slider->slider_lang, 'slider_display' => $slider->slider_display, 'available_langs' => $available_langs, 'current_lang' => $current_lang]);
    }

    public function grid()
    {
        $json = array();
        $results = Slider::with('lang')->get();

        foreach ($results as $row) {
            $slider_id = $row['slider_id'];
            $slider_title = $row['slider_title'];

            $slider_description = strip_tags($row['slider_description'], '');
            $slider_description = $this->substrwords($slider_description, 100);

            $slider_lang = $row->lang ? $row->lang->lang_name : ''; // Sprawdzenie, czy relacja istnieje
            $slider_display = $row['slider_display'];
            $slider_identifier = $row['slider_identifier'];

            $state = "<input data-index=\"$slider_id\" name=\"btSelectItem\" type=\"checkbox\">";
            $action = "<a class=\"btn btn-info\" href=\"/slider/edit/$slider_id/\"><i class=\"fas fa-pen\"></i></a>";

            $json[] = array('state' => $state, 'action' => $action, 'slider_id' => $slider_id, 'slider_title' => $slider_title, 'slider_description' => $slider_description, 'slider_identifier' => $slider_identifier, 'slider_display' => $slider_display, 'slider_lang' => $slider_lang);
        }

        header('Content-Type: application/json');
        echo json_encode($json);
    }

    /**
     * Dodaje nowy slider do bazy danych.
     * Oczekuje danych slider w POST.
     */

    public function add(): void
    {
        $errors = [];

        # Get all input values
        $post = input()->all();

        // Pojedyncze pola
        $slider_identifier = $post['slider_identifier'];
        $slider_title = $post['slider_title'];
        $slider_url = $post['slider_url'];
        $slider_display = $post['slider_display'];
        $slider_lang = $post['slider_lang'];
        $slider_description = $post['slider_description'];


        if (empty($slider_title)) $errors[] = 'Tytuł jest wymagany.';
        if (empty($slider_identifier)) $errors[] = 'Identyfikator jest wymagany.';

        if (!empty($errors)) {
            $this->sendJsonResponse(['success' => true, 'errors' => $errors], 422);
        }

        // Zapisywanie do bazy danych za pomocą Eloquenta
        try {
            $user = Slider::create([
                'slider_identifier' => $slider_identifier,
                'slider_title' => $slider_title,
                'slider_url' => $slider_url,
                'slider_display' => $slider_display,
                'slider_lang' => $slider_lang,
                'slider_description' => $slider_description,
                'slider_position' => 0
            ]);

            $this->sendJsonResponse(['success' => true, 'message' => 'Slider został dodany.', 'slider_id' => $user->slider_id]);
        } catch (\Exception $e) {
            $this->sendJsonResponse(['success' => false, 'message' => 'Wystąpił błąd podczas dodawania slidera: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Aktualizuje dane slidera w bazie danych.
     * Oczekuje slider_id i innych danych w POST.
     */
    public function update(): void
    {
        # Get all input values
        $post = input()->all();

        // Pojedyncze pola
        $slider_id = $post['slider_id'];
        $slider_identifier = $post['slider_identifier'];
        $slider_title = $post['slider_title'];
        $slider_url = $post['slider_url'];
        $slider_display = $post['slider_display'];
        $slider_lang = $post['slider_lang'];
        $slider_description = $post['slider_description'];

        // 1. Walidacja danych
        if (empty($slider_id) || !is_numeric($slider_id)) {
            $this->sendJsonResponse(['success' => true, 'error' => 'Brak lub nieprawidłowy identyfikator slidera.'], 404);
        }

        try {
            Slider::where('slider_id', $slider_id)->update([
                'slider_identifier' => $slider_identifier,
                'slider_title' => $slider_title,
                'slider_url' => $slider_url,
                'slider_display' => $slider_display,
                'slider_lang' => $slider_lang,
                'slider_description' => $slider_description
            ]);
            $this->sendJsonResponse(['success' => true, 'message' => 'Dane slidera zostały pomyślnie zaktualizowane.']);
        } catch (\Exception $e) {
            $this->sendJsonResponse(['success' => false, 'error' => 'Wystąpił błąd podczas aktualizacji slidera: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Usuwa slider z bazy danych.
     * Oczekuje slider_id w danych POST.
     */
    public function remove(): void
    {
        # Get all input values
        $post = input()->all();

        $slider_id = $post['id'];

        // 2. Walidacja ID
        if (empty($slider_id) || !is_numeric($slider_id)) {
            $this->sendJsonResponse(['success' => true, 'error' => 'Brak lub nieprawidłowy identyfikator slidera.'], 422);
        }

        try {

            $deletedRows = Slider::where('slider_id', $slider_id)->delete(); // Usunięcie slidera
            SliderFiles::where('file_main_id', $slider_id)->delete(); // Usunięcie plików slidera

            if ($deletedRows > 0) {
                // Jeśli usunięto slider, zwróć sukces
                $this->sendJsonResponse(['success' => true, 'message' => 'Slider został pomyślnie usunięty.']);
            } else {
                $this->sendJsonResponse(['success' => true, 'error' => 'Slider o podanym ID nie istnieje.'], 404);
            }
        } catch (\Exception $e) {
            // Obsługa błędów bazy danych
            $this->sendJsonResponse(['success' => false, 'error' => 'Wystąpił błąd podczas usuwania slidera: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Aktualizuje dane slidera w trybie inline.
     * Oczekuje slider_id i innych danych w POST.
     */
    public function inline(): void
    {
        # Get all input values
        $post = input()->all();

        // Pojedyncze pola
        $slider_id = $post['pk']; // ID bloku
        $field = $post['name']; // Nazwa pola do aktualizacji
        $value = $post['value']; // Nowa wartość

        // 1. Walidacja danych
        if (empty($slider_id) || !is_numeric($slider_id)) {
            $this->sendJsonResponse(['success' => true, 'error' => 'Brak lub nieprawidłowy identyfikator slidera.'], 422);
        }

        // 2. Aktualizacja danych w bazie danych
        try {
            Slider::where('slider_id', $slider_id)->update([$field => $value]);
        } catch (\Exception $e) {
            $this->sendJsonResponse(['success' => false, 'error' => 'Wystąpił błąd podczas aktualizacji slidera: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Pliki slidera
     */

    public function gridFiles($id = 0)
    {
        $json = array();
        $results = SliderFiles::where('file_main_id', $id)->orderBy('file_position', 'asc')->get();

        foreach ($results as $row) {

            $file_id = $row['file_id'];
            $file_name = $row['file_name'];
            $file_type = $row['file_type'];
            $file_created_at = $row['file_created_at'];

            $state = '<input data-index="' . $file_id . '" name="btSelectItem" type="checkbox">';
            $pathinfo = pathinfo($file_name);
            $extension = $pathinfo['extension'];
            $imgfile = $file_id . '.' . $extension;
            $upload_dir = $_ENV['SLIDERFILESPATH'];
            $filepath = $upload_dir . $imgfile;

            $file_move = '<span class="move"><i class="fa fa-arrows" aria-hidden="true"></i></span>';
            $file_src = '<a data-fancybox data-type="image" href="/' . $filepath . '" title="Pobierz"><img src="/mthumb.php?src=' . $filepath . '&h=56&w=80&zc=1" alt="Miniatura" /></a>';
            $action = '<a class="btn btn-info" data-fancybox data-type="image" href="/' . $filepath . '" title="Pobierz"><i class="fa-solid fa-magnifying-glass"></i></a> <a class="btn btn-success btn_download_module white" href="/api/slider/downloadfiles/' . $file_id . '/" title="Pobierz"><i class="fas fa-file-download"></i></a>';

            $json[] = array(
                'state' => $state,
                'file_move' => $file_move,
                'file_id' => $file_id,
                'file_src' => $file_src,
                'file_name' => $file_name,
                'file_type' => $file_type,
                'file_created_at' => $file_created_at,
                'action' => $action
            );
        }

        echo json_encode($json);
    }

    public function uploadFiles($file_main_id)
    {
        $file_tmp = $_FILES['file']['tmp_name'];
        $file_name = $_FILES['file']['name'];
        $file_type = $_FILES['file']['type'];
        $file_size = $_FILES['file']['size'];

        $config = SliderConfig::find(1);
        $slider_width = $config->slider_width;
        $slider_height = $config->slider_height;
        $slider_quality = $config->slider_quality;
        $slider_format = $config->slider_format; // 'webp', 'jpg', 'png', 'original'

        // -------------------------------------------------------------------
        // 1. POBIERANIE NAJWYŻSZEJ POZYCJI I OBLICZANIE NOWEJ
        // -------------------------------------------------------------------

        try {
            // Używamy query buildera na modelu SliderFiles:
            $max_position = SliderFiles::where('file_main_id', $file_main_id)->max('file_position');

            // Jeśli max_position jest null (tzn. brak rekordów), używamy 0.
            // Nowa pozycja to max_position + 1.
            $new_position = is_null($max_position) ? 1 : $max_position + 1;
        } catch (\Exception $e) {
            // Obsługa błędu, 
            $this->sendJsonResponse([
                'success' => false,
                'message' => 'Błąd bazy danych przy pobieraniu pozycji: ' . $e->getMessage()
            ], 500);
            return;
        }

        if (!empty($file_name)) {

            try {
                $slider = SliderFiles::create([
                    'file_name' => $file_name,
                    'file_size' => $file_size,
                    'file_type' => $file_type,
                    'file_main_id' => $file_main_id,
                    'file_position' => $new_position
                ]);
            } catch (\Exception $e) {
                $this->sendJsonResponse(['success' => false, 'message' => 'Wystąpił błąd podczas dodawania pliku: ' . $e->getMessage()], 500);
            }

            $lastid = $slider->file_id;

            $pathinfo = pathinfo($file_name);
            $extension = $pathinfo['extension'];

            $upload_dir = $_ENV['SLIDERFILESPATH'];
            $upload_file = $upload_dir . $lastid . '.' . $extension;

            if (file_exists($file_tmp)) {

                try {
                    //Image::useImageDriver('gd');
                    $image = Image::load($file_tmp);

                    // 1. USTAW ROZMIAR (Skalowanie)
                    if ($slider_width > 0 && $slider_height > 0) {
                        // Możesz użyć metody resize() do precyzyjnego skalowania,
                        // lub max() / fit() jeśli potrzebujesz zachowania proporcji:
                        // Poniżej używamy resize() - jeśli potrzebujesz zachowania proporcji, użyj fit(Fit::Contain, $slider_width, $slider_height)
                        $image->width($slider_width)
                            ->height($slider_height);
                    } elseif ($slider_width > 0) {
                        // Skalowanie tylko do szerokości (zachowuje proporcje)
                        $image->width($slider_width);
                    } elseif ($slider_height > 0) {
                        // Skalowanie tylko do wysokości (zachowuje proporcje)
                        $image->height($slider_height);
                    }

                    // 2. USTAW JAKOŚĆ KOMPRESJI
                    if ($slider_quality >= 1 && $slider_quality <= 100) {
                        $image->quality($slider_quality);
                    }

                    // 3. KONWERSJA NA FORMAT
                    if ($slider_format && $slider_format !== 'original') {

                        // Określ nazwę nowego pliku i rozszerzenie
                        $new_extension = strtolower($slider_format);
                        $new_upload_file = $upload_dir . $lastid . '.' . $new_extension;
       
                        // Zapisz zmanipulowany plik do NOWEJ ścieżki
                        $image->save($new_upload_file);

                        $this->sendJsonResponse([
                            'success' => true,
                            'message' => 'Plik/Pliki zostały poprawnie wgrane do CRM!',
                            'file_main_id' => $slider->file_main_id,
                            'file_id' => $lastid
                        ]);
                    } else {
                        // Jeśli 'original' lub brak konwersji, po prostu zapisz modyfikacje do oryginalnej ścieżki
                        $image->save($upload_file);

                        $this->sendJsonResponse([
                            'success' => true,
                            'message' => 'Plik/Pliki zostały poprawnie wgrane do CRM!',
                            'file_main_id' => $slider->file_main_id,
                            'file_id' => $lastid
                        ]);
                    }
                } catch (\Exception $e) {
                    $errorMessage = 'Coś poszło nie tak! Plik nie został wgrany na serwer. Sprawdź czy masz rozszerzenie php ImageMagick!';

                    // Opcjonalnie: szczegółowy błąd z $_FILES
                    if (isset($_FILES['file']['error']) && $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
                        $errorMessage .= ' Kod błędu: ' . $_FILES['file']['error'];
                    }

                    $this->sendJsonResponse([
                        'success' => false,
                        'message' => $errorMessage,
                    ], 500);
                }
            }
        } else {

            $errorMessage = 'Brak nazwy pliku!';
            $this->sendJsonResponse([
                'success' => false,
                'message' => $errorMessage,
            ], 500);
        }
    }

    public function removeFiles()
    {
        $post = $_POST;
        $file_id = $post['id'];

        // 1. Walidacja danych
        if (empty($file_id) || !is_numeric($file_id)) {
            $this->sendJsonResponse(['success' => true, 'error' => 'Brak lub nieprawidłowy identyfikator file_id pliku.'], 422);
        }

        $results = SliderFiles::where('file_id', $file_id)->get();
        foreach ($results as $row) {

            $file_name = $row['file_name'];
            $pathinfo = pathinfo($file_name);
            $extension = $pathinfo['extension'];
            $upload_dir = $_ENV['SLIDERFILESPATH'];
            $upload_file = $upload_dir . $file_id . '.' . $extension;

            try {
                $deletedRows = SliderFiles::where('file_id', $file_id)->delete(); // Usunięcie slidera

                if ($deletedRows > 0) {
                    // Jeśli usunięto slider, zwróć sukces
                    $this->sendJsonResponse(['success' => true, 'message' => 'Plik/Pliki został(y) pomyślnie usunięty(e).']);
                } else {
                    $this->sendJsonResponse(['success' => true, 'error' => 'Plik o podanym ID nie istnieje.'], 404);
                }
            } catch (\Exception $e) {
                // Obsługa błędów bazy danych
                $this->sendJsonResponse(['success' => false, 'error' => 'Wystąpił błąd podczas usuwania pliku/plików: ' . $e->getMessage()], 500);
            }

            if (file_exists($upload_file)) {
                unlink($upload_file);
            }
        }
    }

    public function downloadFiles($file_id)
    {
        $results = SliderFiles::where('file_id', $file_id)->get();

        foreach ($results as $row) {
            $filename = $row['file_name'];

            $pathinfo = pathinfo($filename);
            $extension = $pathinfo['extension'];

            $imgfile = $file_id . '.' . $extension;
            $upload_dir = $_ENV['SLIDERFILESPATH'];

            $filepath = $upload_dir . $imgfile;
        }

        if (file_exists($filepath)) {
            if (!empty($filename)) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename=' . basename($filename));
                header('Content-Transfer-Encoding: binary');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($filepath));
                ob_clean();
                flush();
                readfile($filepath);
                exit;
            }
        } else {
            echo 'Brak dostępu! skontaktuj się z administratorem!';
        }
    }

    public function orderFiles()
    {
        $post = $_POST;

        $file_id = $post['id'];
        $file_position = $post['position'];

        $data = array(
            'file_position' => $file_position,
        );

        SliderFiles::where('file_id', $file_id)->update($data);
    }

    public function saveConfig(): void
    {
        # Get all input values
        $post = input()->all();

        $slider_id = $post['slider_id'];
        $slider_width = $post['slider_width'] ?? '';
        $slider_height = $post['slider_height'] ?? '';
        $slider_quality = $post['slider_quality'] ?? '85';
        $slider_format = $post['slider_format'];

        try {
            # Próbuj zaktualizować lub stworzyć nowy rekord
            SliderConfig::updateOrCreate(
                ['slider_main_id' => $slider_id], // Kryteria wyszukiwania
                ['slider_width' => $slider_width, 'slider_height' => $slider_height, 'slider_quality' => $slider_quality, 'slider_format' => $slider_format] // Dane do aktualizacji lub wstawienia
            );

            $this->sendJsonResponse(['success' => true, 'message' => 'Ustawienia zostały pomyślnie zaktualizowane lub dodane.']);
        } catch (\Exception $e) {
            $this->sendJsonResponse(['success' => false, 'error' => 'Wystąpił błąd podczas aktualizacji lub dodawania Ustawień: ' . $e->getMessage()], 500);
        }
    }
}
