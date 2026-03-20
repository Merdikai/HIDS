<?php 
include('connection.php');
include("lang.php"); // translations

// ==============================
// Get current theme
// ==============================
$currentTheme = $_SESSION['admin_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="<?php echo $currentLang; ?>" dir="<?php echo in_array($currentLang,['ar'])?'rtl':'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo t("pending_accounts"); ?></title>
    <link href="style2.css" rel="stylesheet" type="text/css" media="screen"/>
    <link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <script type="text/javascript" src="js/jquery.min.js"></script>

    <style>
        /* =======================
           BODY THEME
        ======================= */
        body.light { background: #f4f7fb; color: #333; }
        body.dark { background: #1e1e1e; color: #f0f0f0; }

        #container {
            display: flex;
            justify-content: center;
            padding: 30px;
            min-height: 100vh;
        }
        .content { width: 100%; max-width: 1000px; }

        .pbtable {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* =======================
           TABLE THEME
        ======================= */
        body.light .pbtable { background: #fff; color:#333; }
        body.light .pbtable thead { background:#003B73; color:#fff; }
        body.light .pbtable tbody tr:nth-child(even){ background:#f1f1f1; }
        body.light .pbtable tbody tr:hover{ background:#e0f0ff; }

        body.dark .pbtable { background:#2b2b2b; color:#f0f0f0; }
        body.dark .pbtable thead { background:#111; color:#f0f0f0; }
        body.dark .pbtable tbody tr:nth-child(even){ background:#333; }
        body.dark .pbtable tbody tr:hover{ background:#444; }

        .pbtable th, .pbtable td { padding: 12px 15px; text-align: left; }
        .pbtable img { width: 20px; height: 20px; }
    </style>

    <script type="text/javascript">
    function delete_confirm(){
        var result = confirm("<?php echo t('confirm_delete'); ?>");
        return result;
    }

    $(document).ready(function(){
        $('#select_all').on('click',function(){
            if(this.checked){
                $('.checkbox').each(function(){ this.checked = true; });
            }else{ $('.checkbox').each(function(){ this.checked = false; }); }
        });

        $('.checkbox').on('click',function(){
            $('#select_all').prop('checked', $('.checkbox:checked').length == $('.checkbox').length);
        });
    });

    function ConfirmIgnore(){
        return confirm('<?php echo t("confirm_ignore"); ?>');
    }
    </script>
</head>

<body class="<?php echo $currentTheme; ?>">

    <div id="container">
        <div class="content">
            <h3 class="fw-bold mb-4 text-center"><?php echo t("pending_accounts"); ?></h3>
            <table class="pbtable">
                <thead>
                    <tr>
                        <th><?php echo t("id"); ?></th>
                        <th><?php echo t("first_name"); ?></th>
                        <th><?php echo t("last_name"); ?></th>
                        <th><?php echo t("organization"); ?></th>
                        <th><?php echo t("position"); ?></th>
                        <th><?php echo t("approve"); ?></th>
                        <th><?php echo t("delete"); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn,"SELECT * FROM Pending");
                    $count=mysqli_num_rows($result);
                    if($count==0){
                        echo "<tr><td colspan='7' class='text-center text-danger' style='font-size:1.2rem;'>".t("no_pending_accounts")."</td></tr>";
                    }
                    while($row = mysqli_fetch_array($result)){
                        $dbid = $row['ID'];
                        $fname = $row['Firstname'];
                        $lname = $row['Lastname'];
                        $org = $row['organization'];
                        $pos = $row['position'];
                    ?>
                    <tr>
                        <td><?php echo $dbid;?></td>
                        <td><?php echo $fname;?></td>
                        <td><?php echo $lname;?></td>
                        <td><?php echo $org;?></td>
                        <td><?php echo $pos;?></td>
                        <td>
                            <a href="approve.php?ID=<?php echo $dbid;?>" onclick="return confirm('<?php echo t('confirm_approve'); ?> (<?php echo $fname; ?>)?');">
                                <img src="tick.png" alt="<?php echo t('approve'); ?>">
                            </a>
                        </td>
                        <td>
                            <a href="delete.php?ID=<?php echo $dbid;?>" onclick="return confirm('<?php echo t('confirm_delete'); ?> (<?php echo $fname; ?>)?');">
                                <img src="wrong.png" alt="<?php echo t('delete'); ?>">
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
