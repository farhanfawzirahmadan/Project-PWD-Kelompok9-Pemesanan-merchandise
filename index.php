<?php
require_once "auth.php";

if ($_SESSION["role"] === "admin") {
    header("Location: data_merchandise.php");
} else {
    header("Location: transaksi_form.php");
}
exit;
