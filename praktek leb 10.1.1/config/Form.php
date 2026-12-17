<?php
/**
 * config/Form.php
 * Class OOP Form Dinamis untuk membuat dan menampilkan form HTML.
 * Mendukung tipe: text, password, number, email, date, textarea, select, radio, checkbox, file, hidden.
 */

class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $submitName;
    private $submitClass;
    private $cancelUrl;
    private $hasFile = false;

    public function __construct(
        $action = '',
        $submit = 'Submit Form',
        $submitName = 'submit',
        $submitClass = 'btn btn-primary',
        $cancelUrl = ''
    ) {
        $this->action      = $action;
        $this->submit      = $submit;
        $this->submitName  = $submitName;
        $this->submitClass = $submitClass;
        $this->cancelUrl   = $cancelUrl;
    }

    /**
     * Tambah field ke dalam form
     *
     * @param string $name    Atribut name input
     * @param string $label   Label yang ditampilkan
     * @param string $type    text|password|number|email|date|textarea|select|radio|checkbox|file|hidden|html
     * @param array  $options Pilihan untuk select/radio/checkbox (['val' => 'Label'])
     * @param array  $attrs   Atribut tambahan: value, placeholder, required, min, accept, html, dll.
     */
    public function addField($name, $label, $type = 'text', $options = [], $attrs = [])
    {
        $allowed = [
            'text', 'password', 'number', 'email', 'date',
            'textarea', 'select', 'radio', 'checkbox', 'file', 'hidden', 'html'
        ];
        if (!in_array($type, $allowed, true)) {
            $type = 'text';
        }
        if ($type === 'file') {
            $this->hasFile = true;
        }

        $this->fields[] = [
            'name'    => $name,
            'label'   => $label,
            'type'    => $type,
            'options' => $options,
            'attrs'   => $attrs,
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Render seluruh form beserta field dan tombol aksi
     */
    public function displayForm()
    {
        $enctype = $this->hasFile ? ' enctype="multipart/form-data"' : '';
        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $enctype . '>';

        foreach ($this->fields as $field) {
            $name  = $this->e($field['name']);
            $type  = $field['type'];
            $attrs = $field['attrs'];

            if ($type === 'hidden') {
                $val = $this->e($attrs['value'] ?? '');
                echo '<input type="hidden" name="' . $name . '" value="' . $val . '">';
                continue;
            }

            echo '<div class="form-group">';
            echo '<label>' . $this->e($field['label']) . '</label>';

            $required    = !empty($attrs['required']) ? ' required' : '';
            $placeholder = isset($attrs['placeholder']) ? ' placeholder="' . $this->e($attrs['placeholder']) . '"' : '';
            $min         = isset($attrs['min']) ? ' min="' . $this->e($attrs['min']) . '"' : '';
            $accept      = isset($attrs['accept']) ? ' accept="' . $this->e($attrs['accept']) . '"' : '';
            $value       = $attrs['value'] ?? '';

            switch ($type) {
                case 'textarea':
                    echo '<textarea name="' . $name . '" class="form-control" rows="4"' . $placeholder . $required . '>'
                        . $this->e($value) . '</textarea>';
                    break;

                case 'select':
                    echo '<select name="' . $name . '" class="form-control"' . $required . '>';
                    foreach ($field['options'] as $v => $label) {
                        $selected = ((string)$value === (string)$v) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case 'radio':
                    echo '<div>';
                    foreach ($field['options'] as $v => $label) {
                        $checked = ((string)$value === (string)$v) ? ' checked' : '';
                        echo '<label style="display:inline-block;margin-right:14px;font-weight:normal;">'
                            . '<input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $checked . $required . ' style="width:auto;"> '
                            . $this->e($label) . '</label>';
                    }
                    echo '</div>';
                    break;

                case 'checkbox':
                    $checkedValues = is_array($value) ? $value : [];
                    echo '<div>';
                    foreach ($field['options'] as $v => $label) {
                        $checked = in_array($v, $checkedValues, true) ? ' checked' : '';
                        echo '<label style="display:inline-block;margin-right:14px;font-weight:normal;">'
                            . '<input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $checked . ' style="width:auto;"> '
                            . $this->e($label) . '</label>';
                    }
                    echo '</div>';
                    break;

                case 'file':
                    echo '<input type="file" name="' . $name . '" class="form-control"' . $accept . $required . '>';
                    break;

                case 'html':
                    echo $attrs['html'] ?? '';
                    break;

                case 'password':
                    echo '<input type="password" name="' . $name . '" class="form-control"' . $placeholder . $required . '>';
                    break;

                default:
                    // text, number, email, date
                    echo '<input type="' . $this->e($type) . '" name="' . $name . '" class="form-control" value="' . $this->e($value) . '"'
                        . $placeholder . $min . $required . '>';
                    break;
            }

            echo '</div>';
        }

        echo '<div class="form-actions" style="display:flex;gap:10px;margin-top:16px;">';
        echo '<button type="submit" name="' . $this->e($this->submitName) . '" class="' . $this->e($this->submitClass) . '">'
            . $this->submit . '</button>';
        if ($this->cancelUrl !== '') {
            echo '<a href="' . $this->e($this->cancelUrl) . '" class="btn btn-outline">↩ Batal</a>';
        }
        echo '</div>';

        echo '</form>';
    }
}
