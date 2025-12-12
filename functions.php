<?php
// header('Content-Type: text/html; charset=utf-8');

// BASE FOLDER
$base = "MISI_PALESTIN";

// CREATE ROOT FOLDER + DEFAULT SUBFOLDERS IF NOT EXISTS
if (!file_exists($base)) {
    mkdir($base, 0777, true);
    $default = ["Crew", "Cargo", "Official_Documents", "Emergency"];
    foreach ($default as $d) {
        mkdir("$base/$d", 0777, true);
    }
}

function safeName($name)
{
    return preg_replace('/[^A-Za-z0-9_\- ]/', '', trim($name));
}

// GET ALL FOLDERS RECURSIVE
function getFolders($dir)
{
    $result = [];
    foreach (scandir($dir) as $item) {
        if ($item == "." || $item == "..")
            continue;
        $path = "$dir/$item";
        if (is_dir($path)) {
            $result[] = $path;
            $result = array_merge($result, getFolders($path));
        }
    }
    return $result;
}

// GET ALL FILES RECURSIVE
function getFiles($dir)
{
    $files = [];
    foreach (scandir($dir) as $f) {
        if ($f == "." || $f == "..")
            continue;
        $path = "$dir/$f";
        if (is_file($path))
            $files[] = $path;
        if (is_dir($path))
            $files = array_merge($files, getFiles($path));
    }
    return $files;
}

// DISPLAY TREE VIEW
function renderTree($dir, $level = 0)
{
    $items = scandir($dir);
    $out = "";

    foreach ($items as $item) {
        if ($item == "." || $item == "..")
            continue;

        $path = "$dir/$item";
        $indent = str_repeat("&nbsp;&nbsp;&nbsp;&nbsp;", $level);

        if (is_dir($path)) {
            $out .= "$indent 📁 <strong>$item</strong><br>";
            $out .= renderTree($path, $level + 1);
        } else {
            $out .= "$indent 📄 $item<br>";
        }
    }
    return $out;
}

/* ------------------ ACTIONS ------------------ */

// CREATE FOLDER
if (isset($_POST['create_folder'])) {
    $parent = $_POST['parent_folder'];
    $name = safeName($_POST['folder_name']);
    $path = "$parent/$name";

    if (!file_exists($path)) {
        mkdir($path, 0777, true);
        header("Location: index.php?message=" . urlencode("✅ Folder created: $path") . "#create-folder");
    } else {
        header("Location: index.php#create-folder?error=⚠ Folder already exists");
    }
    exit;
}

// CREATE FILE
if (isset($_POST['create_file'])) {
    $parent = $_POST['file_location'];
    $name = safeName($_POST['file_name']);
    $text = $_POST['file_content'];

    if (substr($name, -4) !== ".txt")
        $name .= ".txt";
    $path = "$parent/$name";

    file_put_contents($path, $text);
    header("Location: index.php?message=" . urlencode("✅ File created: $name") . "#create-file");
    exit;
}

// READ FILE
if (isset($_POST['read_file'])) {
    $path = $_POST['file_path'];
    $content = file_get_contents($path);
    header("Location: index.php?file_content=" . urlencode($content) . "&file=" . urlencode($path) . "#read-file");
    exit;
}

// APPEND FILE
if (isset($_POST['append_file'])) {
    $path = $_POST['file_path'];
    $text = "\n" . $_POST['append_content'];

    file_put_contents($path, $text, FILE_APPEND);
    $updated = file_get_contents($path);

    header("Location: index.php?file_content=" . urlencode($updated) . "&message=" . urlencode("✅ Content appended") . "#append-file");
    exit;
}

// DELETE FILE
if (isset($_POST['delete_file'])) {
    unlink($_POST['file_path']);
    header("Location:index.php?message=" . urlencode("✅ File deleted") . "#delete-file");
    exit;
}

// DELETE FOLDER
if (isset($_POST['delete_folder'])) {
    $folder = $_POST['folder_path'];

    if ($folder == $base) {
        header("Location:index.php?error=" . urlencode("❌ Cannot delete root MISI_PALESTIN folder") . "#delete-folder");
        exit;
    }

    function delFolder($dir)
    {
        foreach (scandir($dir) as $i) {
            if ($i == "." || $i == "..")
                continue;
            $path = "$dir/$i";
            if (is_dir($path))
                delFolder($path);
            else
                unlink($path);
        }
        rmdir($dir);
    }

    delFolder($folder);
    header("Location:index.php?message=" . urlencode("✅ Folder deleted") . "#delete-folder");
    exit;
}
?>