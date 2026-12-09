<?php

class PertandinganViewModel {
    private $model;
    private $timModel;
    private $gameModel;

    public function __construct($model, $timModel, $gameModel) {
        $this->model = $model;
        $this->timModel = $timModel;
        $this->gameModel = $gameModel;
    }

    private function esc($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    private function renderLayout($title, $content) {
        $layout = file_get_contents(__DIR__ . '/../Views/layout.html');
        return str_replace(
            ['{{TITLE}}', '{{ACTIVE_TIM}}', '{{ACTIVE_PEMAIN}}', '{{ACTIVE_GAME}}', '{{ACTIVE_PERTANDINGAN}}', '{{CONTENT}}'],
            [$this->esc($title), '', '', '', 'active', $content],
            $layout
        );
    }

    public function renderList() {
        $data = $this->model->getAll();
        $rows = '';
        $no = 1;

        foreach ($data as $row) {
            $id = $this->esc($row['id']);
            $rows .= "<tr>
                <td>{$no}</td>
                <td>" . $this->esc($row['nama_tim']) . "</td>
                <td>" . $this->esc($row['nama_game']) . "</td>
                <td>" . $this->esc($row['tanggal_tanding']) . "</td>
                <td>" . $this->esc($row['skor']) . "</td>
                <td>
                    <a href='index.php?entity=pertandingan&action=edit&id={$id}' class='btn btn-edit'>Edit</a>
                    <a href='index.php?entity=pertandingan&action=delete&id={$id}' class='btn btn-delete' onclick=\"return confirm('Hapus pertandingan ini?')\">Hapus</a>
                </td>
            </tr>";
            $no++;
        }

        $tpl = file_get_contents(__DIR__ . '/../Views/pertandingan_list.html');
        $content = str_replace(['{{ROWS}}', '{{TOTAL}}'], [$rows, count($data)], $tpl);
        return $this->renderLayout('Data Pertandingan', $content);
    }

    public function renderForm($id = null) {
        $data = $id ? $this->model->getById($id) : null;
        $timList = $this->timModel->getAll();
        $gameList = $this->gameModel->getAll();

        $timOptions = '';
        foreach ($timList as $t) {
            $selected = ($data && $data['id_tim'] == $t['id']) ? 'selected' : '';
            $timOptions .= "<option value='" . $this->esc($t['id']) . "' {$selected}>"
                         . $this->esc($t['nama_tim']) . "</option>";
        }

        $gameOptions = '';
        foreach ($gameList as $g) {
            $selected = ($data && $data['id_game'] == $g['id']) ? 'selected' : '';
            $gameOptions .= "<option value='" . $this->esc($g['id']) . "' {$selected}>"
                          . $this->esc($g['nama_game']) . "</option>";
        }

        $title = $data ? 'Edit Pertandingan' : 'Tambah Pertandingan';
        $action = $data ? "index.php?entity=pertandingan&action=update&id=" . $this->esc($id) : "index.php?entity=pertandingan&action=store";

        $tpl = file_get_contents(__DIR__ . '/../Views/pertandingan_form.html');
        $content = str_replace(
            ['{{FORM_TITLE}}', '{{FORM_ACTION}}', '{{TIM_OPTIONS}}', '{{GAME_OPTIONS}}', '{{TANGGAL_TANDING}}', '{{SKOR}}'],
            [
                $title,
                $action,
                $timOptions,
                $gameOptions,
                $data ? $this->esc($data['tanggal_tanding']) : '',
                $data ? $this->esc($data['skor']) : ''
            ],
            $tpl
        );
        return $this->renderLayout($title, $content);
    }

    public function store($post) {
        $this->model->create($post['id_tim'], $post['id_game'], $post['tanggal_tanding'], $post['skor']);
    }

    public function update($id, $post) {
        $this->model->update($id, $post['id_tim'], $post['id_game'], $post['tanggal_tanding'], $post['skor']);
    }

    public function delete($id) {
        $this->model->delete($id);
    }
}