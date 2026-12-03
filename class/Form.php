<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [])
    {
        $allowed = [
            "text", "number", "textarea",
            "select", "radio", "checkbox", "password"
        ];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $options = $field["options"];
            $value = $options["value"] ?? "";
            $required = !empty($options["required"]) ? " required" : "";

            echo '<tr><td><label>' . $this->e($field["label"]) .
                '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' .
                        $required . '>' . $this->e($value) .
                        '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $required . '>';
                    foreach ($options as $v => $label) {
                        if (!is_int($v)) {
                            $selected = ((string)$v === (string)$value)
                                ? " selected" : "";
                            echo '<option value="' . $this->e($v) .
                                '"' . $selected . '>' .
                                $this->e($label) . '</option>';
                        }
                    }
                    echo '</select>';
                    break;

                case "radio":
                case "checkbox":
                    foreach ($options["choices"] ?? [] as $v => $label) {
                        $checked = ($field["type"] === "radio")
                            ? ((string)$value === (string)$v ? " checked" : "")
                            : (in_array($v, (array)$value, true) ? " checked" : "");

                        $inputName = $field["type"] === "checkbox"
                            ? $name . '[]' : $name;

                        echo '<label><input type="' . $field["type"] .
                            '" name="' . $inputName .
                            '" value="' . $this->e($v) . '"' .
                            $checked . '> ' . $this->e($label) .
                            '</label> ';
                    }
                    break;

                default:
                    $type = $field["type"];
                    $min = isset($options["min"])
                        ? ' min="' . $this->e($options["min"]) . '"' : "";

                    echo '<input type="' . $type .
                        '" name="' . $name .
                        '" value="' . $this->e($value) . '"' .
                        $min . $required . '>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' .
            $this->e($this->submit) . '</button></td></tr>';

        echo '</table></form>';
    }
}
?>