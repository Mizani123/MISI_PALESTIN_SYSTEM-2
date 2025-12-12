<?php require_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Management System - Palestine Mission</title>
    <link rel="stylesheet" href="style.css">
</head>

<!-- get message from function -->
<?php if (isset($_GET['message'])): ?>
    <script>
        alert("<?php echo $_GET['message']; ?>");
        window.history.replaceState({}, document.title, "index.php");  //untuk elakkan pop up berulang
    </script>
<?php endif; ?>

<!-- get error dari function -->
<?php if (isset($_GET['error'])): ?>
    <script>
        alert("<?php echo $_GET['error']; ?>");
        window.history.replaceState({}, document.title, "index.php");
    </script>
<?php endif; ?>

<body>
    <div class="container">
        <header>
            <h1>🕊 PALESTINE MISSION DOCUMENT MANAGEMENT SYSTEM</h1>
            <p>Logistics and Documentation Unit - Humanitarian Mission</p>
        </header>

        <!-- navigation -->
        <nav class="main-nav">
            <ul>
                <li><a href="#create-folder">Create Folder</a></li>
                <li><a href="#create-file">Create File</a></li>
                <li><a href="#read-file">Read File</a></li>
                <li><a href="#append-file">Append Content</a></li>
                <li><a href="#delete-file">Delete File</a></li>
                <li><a href="#delete-folder">Delete Folder</a></li>
            </ul>
        </nav>

        <!-- 2 COLUMN LAYOUT -->
        <main style="display: flex; gap: 20px; align-items: flex-start;">

            <!-- LEFT: TREE -->
            <div
                style="flex:1; background:white; padding:15px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1); max-height:800px; overflow-y:auto;">
                <h2 style="font-size:1.2rem; margin-bottom:10px;">📂 FILE & FOLDER TREE</h2>
                <div style="font-family:monospace;font-size:14px;line-height:1.5;">
                    <?php echo renderTree("MISI_PALESTIN"); ?>
                </div>
            </div>

            <!-- RIGHT: FORMS -->
            <div style="flex:3;">

                <!-- CREATE FOLDER -->
                <section id="create-folder" class="section">
                    <h2>📁 CREATE NEW FOLDER</h2>
                    <form action="functions.php" method="POST">
                        <div class="form-group">
                            <label>Parent Folder:</label>
                            <select name="parent_folder">
                                <option value="MISI_PALESTIN">MISI_PALESTIN (Root)</option>
                                <?php $folders = getFolders("MISI_PALESTIN");
                                foreach ($folders as $folder)
                                    echo "<option value='$folder'>$folder</option>"; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>New Folder Name:</label>
                            <input type="text" name="folder_name" required placeholder="Example: Mission1">
                        </div>

                        <button type="submit" name="create_folder" class="btn btn-primary">Create Folder</button>
                    </form>
                </section>

                <!-- CREATE FILE -->
                <section id="create-file" class="section">
                    <h2>📄 CREATE NEW FILE</h2>
                    <form action="functions.php" method="POST">
                        <div class="form-group">
                            <label>Folder Location:</label>
                            <select name="file_location">
                                <option value="MISI_PALESTIN">MISI_PALESTIN</option>
                                <?php foreach ($folders as $folder)
                                    echo "<option value='$folder'>$folder</option>"; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>File Name (.txt):</label>
                            <input type="text" name="file_name" required>
                        </div>

                        <div class="form-group">
                            <label>File Content:</label>
                            <textarea name="file_content" rows="5"></textarea>
                        </div>

                        <button type="submit" name="create_file" class="btn btn-primary">Create File</button>
                    </form>
                </section>

                <!-- READ FILE -->
                <section id="read-file" class="section">
                    <h2>👁 READ FILE CONTENT</h2>
                    <form action="functions.php" method="POST">
                        <div class="form-group">
                            <label>Select File:</label>
                            <select name="file_path">
                                <option value="" disabled>-- Select File --</option>
                                <?php
                                $files = getFiles("MISI_PALESTIN");
                                $selectedFile = $_POST['file_path'] ?? ($_GET['file'] ?? "");

                                foreach ($files as $file) {
                                    $selected = ($selectedFile === $file) ? "selected" : "";
                                    echo "<option value='$file' $selected>$file</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <button type="submit" name="read_file" class="btn btn-secondary">Read File</button>
                    </form>

                    <?php if (isset($_GET['file_content'])): ?>
                        <div class="file-content">
                            <h3>Content:</h3>
                            <pre><?php echo htmlspecialchars($_GET['file_content']); ?></pre>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- APPEND -->
                <section id="append-file" class="section">
                    <h2>✏ APPEND CONTENT</h2>
                    <form action="functions.php" method="POST">
                        <div class="form-group">
                            <label>Select File:</label>
                            <select name="file_path">
                                <option value="" disabled selected>-- Select File --</option>
                                <?php foreach ($files as $file)
                                    echo "<option value='$file'>$file</option>"; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Content:</label>
                            <textarea name="append_content" rows="5"></textarea>
                        </div>

                        <button type="submit" name="append_file" class="btn btn-warning">Append Content</button>
                    </form>
                </section>

                <!-- DELETE FILE -->
                <section id="delete-file" class="section">
                    <h2>🗑 DELETE FILE</h2>
                    <form action="functions.php" method="POST" onsubmit="return confirm('Confirm delete file?');">
                        <div class="form-group">
                            <label>Select File:</label>
                            <select name="file_path">
                                <option value="" disabled selected>-- Select File --</option>
                                <?php foreach ($files as $file)
                                    echo "<option value='$file'>$file</option>"; ?>
                            </select>
                        </div>
                        <button type="submit" name="delete_file" class="btn btn-danger">Delete File</button>
                    </form>
                </section>

                <!-- DELETE FOLDER -->
                <section id="delete-folder" class="section">
                    <h2>🗂 DELETE FOLDER</h2>
                    <form action="functions.php" method="POST" onsubmit="return confirm('Confirm delete folder?');">
                        <div class="form-group">
                            <label>Select Folder:</label>
                            <select name="folder_path">
                                <option value="" disabled selected>-- Select Folder --</option>
                                <?php foreach ($folders as $folder)
                                    echo "<option value='$folder'>$folder</option>"; ?>
                            </select>
                        </div>
                        <button type="submit" name="delete_folder" class="btn btn-danger">Delete Folder</button>
                    </form>
                </section>

            </div> <!-- end right panel -->
        </main>

        <footer>
            <p>&copy; 2025 Palestine Mission Document Management System</p>
        </footer>

    </div>
    <script>
        // Prevent submit if no file selected
        document.querySelectorAll("form").forEach(form => {
            form.addEventListener("submit", function (e) {

                let select = this.querySelector("select[name='file_path']");

                if (select && select.value === "") {
                    alert("⚠ Please select a file first.");
                    e.preventDefault();
                }

                let folderSelect = this.querySelector("select[name='folder_path']");
                if (folderSelect && folderSelect.value === "") {
                    alert("⚠ Please select a folder first.");
                    e.preventDefault();
                }
            });
        });
    </script>
</body>

</html>