<?php

class GameViewModel {
    private $model;

    public function __construct($model) {
        $this->model = $model;
    }

    private function esc($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    private function renderLayout($title, $content) {
        $layout = file_get_contents(__DIR__ . '/../Views/layout.html');
        return str_replace(
            ['{{TITLE}}', '{{ACTIVE_TIM}}', '{{ACTIVE_PEMAIN}}', '{{ACTIVE_GAME}}', '{{ACTIVE_PERTANDINGAN}}', '{{CONTENT}}'],
            [$this->esc($title), '', '', 'active', '', $content],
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
                <td>" . $this->esc($row['nama_game']) . "</td>
                <td>" . $this->esc($row['genre']) . "</td>
                <td>
                    <a href='index.php?entity=game&action=edit&id={$id}' class='btn btn-edit'>Edit</a>
                    <a href='index.php?entity=game&action=delete&id={$id}' class='btn btn-delete' onclick=\"return confirm('Hapus game ini?')\">Hapus</a>
                </td>
            </tr>";
            $no++;
        }

        $tpl = file_get_contents(__DIR__ . '/../Views/game_list.html');
        $content = str_replace(['{{ROWS}}', '{{TOTAL}}'], [$rows, count($data)], $tpl);
        return $this->renderLayout('Data Game', $content);
    }

    public function renderForm($id = null) {
        $data = $id ? $this->model->getById($id) : null;
        $title = $data ? 'Edit Game' : 'Tambah Game';
        $action = $data ? "index.php?entity=game&action=update&id=" . $this->esc($id) : "index.php?entity=game&action=store";

        $tpl = file_get_contents(__DIR__ . '/../Views/game_form.html');
        $content = str_replace(
            ['{{FORM_TITLE}}', '{{FORM_ACTION}}', '{{NAMA_GAME}}', '{{GENRE}}'],
            [
                $title,
                $action,
                $data ? $this->esc($data['nama_game']) : '',
                $data ? $this->esc($data['genre']) : ''
            ],
            $tpl
        );
        return $this->renderLayout($title, $content);
    }

    public function store($post) {
        $this->model->create($post['nama_game'], $post['genre']);
    }

    public function update($id, $post) {
        $this->model->update($id, $post['nama_game'], $post['genre']);
    }

    public function delete($id) {
        $this->model->delete($id);
    }
}