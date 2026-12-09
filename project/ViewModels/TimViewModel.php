<?php

class TimViewModel {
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
            [$this->esc($title), 'active', '', '', '', $content],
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
                <td>" . $this->esc($row['kota_asal']) . "</td>
                <td>
                    <a href='index.php?entity=tim&action=edit&id={$id}' class='btn btn-edit'>Edit</a>
                    <a href='index.php?entity=tim&action=delete&id={$id}' class='btn btn-delete' onclick=\"return confirm('Hapus tim ini?')\">Hapus</a>
                </td>
            </tr>";
            $no++;
        }

        $tpl = file_get_contents(__DIR__ . '/../Views/tim_list.html');
        $content = str_replace(['{{ROWS}}', '{{TOTAL}}'], [$rows, count($data)], $tpl);
        return $this->renderLayout('Data Tim', $content);
    }

    public function renderForm($id = null) {
        $data = $id ? $this->model->getById($id) : null;
        $title = $data ? 'Edit Tim' : 'Tambah Tim';
        $action = $data ? "index.php?entity=tim&action=update&id=" . $this->esc($id) : "index.php?entity=tim&action=store";

        $tpl = file_get_contents(__DIR__ . '/../Views/tim_form.html');
        $content = str_replace(
            ['{{FORM_TITLE}}', '{{FORM_ACTION}}', '{{NAMA_TIM}}', '{{KOTA_ASAL}}'],
            [
                $title,
                $action,
                $data ? $this->esc($data['nama_tim']) : '',
                $data ? $this->esc($data['kota_asal']) : ''
            ],
            $tpl
        );
        return $this->renderLayout($title, $content);
    }

    public function store($post) {
        $this->model->create($post['nama_tim'], $post['kota_asal']);
    }

    public function update($id, $post) {
        $this->model->update($id, $post['nama_tim'], $post['kota_asal']);
    }

    public function delete($id) {
        $this->model->delete($id);
    }
}