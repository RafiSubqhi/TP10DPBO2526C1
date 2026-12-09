<?php

class PemainViewModel {
    private $model;
    private $timModel;

    public function __construct($model, $timModel) {
        $this->model = $model;
        $this->timModel = $timModel;
    }

    private function esc($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    private function renderLayout($title, $content) {
        $layout = file_get_contents(__DIR__ . '/../Views/layout.html');
        return str_replace(
            ['{{TITLE}}', '{{ACTIVE_TIM}}', '{{ACTIVE_PEMAIN}}', '{{ACTIVE_GAME}}', '{{ACTIVE_PERTANDINGAN}}', '{{CONTENT}}'],
            [$this->esc($title), '', 'active', '', '', $content],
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
                <td>" . $this->esc($row['nickname']) . "</td>
                <td>" . $this->esc($row['role']) . "</td>
                <td>" . $this->esc($row['nama_tim']) . "</td>
                <td>
                    <a href='index.php?entity=pemain&action=edit&id={$id}' class='btn btn-edit'>Edit</a>
                    <a href='index.php?entity=pemain&action=delete&id={$id}' class='btn btn-delete' onclick=\"return confirm('Hapus pemain ini?')\">Hapus</a>
                </td>
            </tr>";
            $no++;
        }

        $tpl = file_get_contents(__DIR__ . '/../Views/pemain_list.html');
        $content = str_replace(['{{ROWS}}', '{{TOTAL}}'], [$rows, count($data)], $tpl);
        return $this->renderLayout('Data Pemain', $content);
    }

    public function renderForm($id = null) {
        $data = $id ? $this->model->getById($id) : null;
        $timList = $this->timModel->getAll();
        $timOptions = '';

        foreach ($timList as $t) {
            $selected = ($data && $data['id_tim'] == $t['id']) ? 'selected' : '';
            $timOptions .= "<option value='" . $this->esc($t['id']) . "' {$selected}>"
                         . $this->esc($t['nama_tim']) . " (" . $this->esc($t['kota_asal']) . ")</option>";
        }

        $title = $data ? 'Edit Pemain' : 'Tambah Pemain';
        $action = $data ? "index.php?entity=pemain&action=update&id=" . $this->esc($id) : "index.php?entity=pemain&action=store";

        $tpl = file_get_contents(__DIR__ . '/../Views/pemain_form.html');
        $content = str_replace(
            ['{{FORM_TITLE}}', '{{FORM_ACTION}}', '{{TIM_OPTIONS}}', '{{NICKNAME}}', '{{ROLE}}'],
            [
                $title,
                $action,
                $timOptions,
                $data ? $this->esc($data['nickname']) : '',
                $data ? $this->esc($data['role']) : ''
            ],
            $tpl
        );
        return $this->renderLayout($title, $content);
    }

    public function store($post) {
        $this->model->create($post['id_tim'], $post['nickname'], $post['role']);
    }

    public function update($id, $post) {
        $this->model->update($id, $post['id_tim'], $post['nickname'], $post['role']);
    }

    public function delete($id) {
        $this->model->delete($id);
    }
}