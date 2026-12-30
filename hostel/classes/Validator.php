<?php
// The same validation rules the forms use (register.php, rooms), as small testable functions.
class Validator {
    public static function name(string $v): bool     { return preg_match("/^[A-Za-z][A-Za-z .'-]{2,59}$/", $v) === 1; }
    public static function regNo(string $v): bool    { return preg_match("/^[A-Za-z0-9-]{5,20}$/", $v) === 1; }
    public static function age(string $v): bool      { return ctype_digit($v) && $v >= 16 && $v <= 60; }
    public static function email(string $v): bool    { return filter_var($v, FILTER_VALIDATE_EMAIL) !== false; }
    public static function phone(string $v): bool    { return preg_match("/^\d{10,13}$/", $v) === 1; }
    public static function password(string $v): bool { return preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/", $v) === 1; }
    public static function roomNumber(string $v): bool { return preg_match("/^[A-Za-z0-9-]{2,10}$/", $v) === 1; }
    public static function capacity(string $v): bool { return ctype_digit($v) && $v >= 1 && $v <= 6; }
}
