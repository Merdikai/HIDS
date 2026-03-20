<?php 
include_once 'connection.php';
include('lang.php'); // translations


// ==============================
// Get current theme
// ==============================
$currentTheme = $_SESSION['admin_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="<?php echo $currentLang; ?>" dir="<?php echo in_array($currentLang,['ar'])?'rtl':'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo t("all_accounts"); ?></title>
    <link href="style2.css" rel="stylesheet" type="text/css" media="screen"/>
    <link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
    <script type="text/javascript" src="js/jquery.min.js"></script>

    <style>
        /* ===== Table Styling ===== */
        .pbtable {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-family: 'Poppins', sans-serif;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .pbtable thead {
            background: linear-gradient(90deg,#003B73,#0074D9);
            color: #fff;
            text-align: left;
        }
        .pbtable thead th {
            padding: 12px 15px;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .pbtable tbody td {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        .pbtable tbody tr:hover {
            background: #f1faff;
        }
        .checkbox {
            width: 18px;
            height: 18px;
        }
        .action-img {
            width: 22px;
            height: 22px;
            cursor: pointer;
        }
        .button_example {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            background: #0074D9;
            color: #fff;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }
        .button_example:hover {
            background: #005bb5;
        }
        .no-entry {
            text-align: center;
            font-size: 1.2rem;
            font-weight: 500;
        }

        /* ===== Theme Support ===== */
        body.light { background: #f4f7fb; color: #333; }
        body.dark { background: #1e1e1e; color: #f0f0f0; }
        body.light .pbtable { background: #fff; color: #333; }
        body.dark .pbtable { background: #2b2b2b; color: #f0f0f0; }
        body.dark .pbtable tbody tr:hover { background: #3a3a3a; }
        body.dark .no-entry { color: #ff8080; }
    </style>

    <script>
    $(document).ready(function(){
        $('#select_all').on('click',function(){
            $('.checkbox').prop('checked', this.checked);
        });
        $('.checkbox').on('click',function(){
            $('#select_all').prop('checked', $('.checkbox:checked').length === $('.checkbox').length);
        });
    });

    function ConfirmDelete(){
        return confirm('<?php echo t("please_login_first"); ?>');
    }
    </script>
</head>
<body class="<?php echo $currentTheme; ?>">
<form method="post">
<div id="container">
    <div class="content">
        <br/>
        <table class="pbtable">
            <thead>
                <tr>
                    <th style='width:20px'><input type="checkbox" id="select_all"/></th>
                    <th><?php echo t("username"); ?></th>
                    <th><?php echo t("position"); ?></th>
                    <th><?php echo t("id"); ?></th>
                    <th><?php echo t("status"); ?></th>
                    <th><?php echo t("approve"); ?></th>
                    <th><?php echo t("remove"); ?></th>
                </tr>
            </thead>
            <tbody>
            <?php
            $result = mysqli_query($conn,"SELECT * FROM account");
            if(mysqli_num_rows($result) == 0){
                echo "<tr><td colspan='7' class='no-entry'>".t("no_account")."</td></tr>";
            }
            while($row = mysqli_fetch_array($result)){
                $dbuname = $row['username'];
                $pos = $row['role'];
                $dbid = $row['ID'];
                $sta = $row['status'];
                if($pos == "Administrator") continue;
            ?>
            <tr>
                <td><input type="checkbox" name="checked_id[]" class="checkbox" value="<?php echo $dbid; ?>"/></td>
                <td><?php echo $dbuname; ?></td>
                <td><?php echo t(strtolower($pos)); ?></td>
                <td><?php echo $dbid; ?></td>
                <td><?php echo t($sta); ?></td>
                <td>
                    <a href="status.php?ID=<?php echo $dbid; ?>" onclick="return confirm('<?php echo t("approve_confirm")." $dbuname?"; ?>');">
                        <img src="<?php echo $sta=="activated" ? 'activate.png' : 'deactivate.png'; ?>" class="action-img"/>
                    </a>
                </td>
                <td>
                    <a href="delete2.php?ID=<?php echo $dbid; ?>" onclick="return confirm('<?php echo t("delete_confirm")." $dbuname?"; ?>');">
                        <img src="deluser.jpg" class="action-img"/>
                    </a>
                </td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
        <br/>
        <input type="submit" class="button_example" name="del" value="<?php echo t("delete"); ?>">
    </div>
</div>
</form>

<?php
if(isset($_POST['del'])){
    $box=$_POST['checked_id'];
    foreach($box as $val){
        mysqli_query($conn,"DELETE FROM account WHERE ID=$val");
    }
    echo "<script>window.location.href='all.php';</script>";
}
?>
</body>
</html>
