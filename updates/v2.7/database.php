<?php
session_start();
error_reporting(1);

$db_config_path = '../application/config/database.php';

if (!isset($_SESSION["license_code"])) {
    $_SESSION["error"] = "Invalid purchase code!";
    header("Location: index.php");
    exit();
}

if (isset($_POST["btn_admin"])) {

    $_SESSION["db_host"] = $_POST['db_host'];
    $_SESSION["db_name"] = $_POST['db_name'];
    $_SESSION["db_user"] = $_POST['db_user'];
    $_SESSION["db_password"] = $_POST['db_password'];


    /* Database Credentials */
    defined("DB_HOST") ? null : define("DB_HOST", $_SESSION["db_host"]);
    defined("DB_USER") ? null : define("DB_USER", $_SESSION["db_user"]);
    defined("DB_PASS") ? null : define("DB_PASS", $_SESSION["db_password"]);
    defined("DB_NAME") ? null : define("DB_NAME", $_SESSION["db_name"]);

    /* Connect */
    $connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $connection->query("SET CHARACTER SET utf8");
    $connection->query("SET NAMES utf8");

    /* check connection */
    if (mysqli_connect_errno()) {
        $error = 0;
    } else {
        
        mysqli_query($connection, "UPDATE settings SET version = '2.7' WHERE id = 1;");

        mysqli_query($connection, "ALTER TABLE `business` ADD `default_meeting` VARCHAR(255) NULL AFTER `wappblaster_key`, ADD `zoom_account_id` VARCHAR(255) NULL AFTER `default_meeting`, ADD `zoom_client_id` VARCHAR(255) NULL AFTER `zoom_account_id`, ADD `zoom_client_secret` VARCHAR(255) NULL AFTER `zoom_client_id`, ADD `meet_client_id` VARCHAR(255) NULL AFTER `zoom_client_secret`, ADD `meet_client_secret` VARCHAR(255) NULL AFTER `meet_client_id`, ADD `meet_redirect_url` VARCHAR(255) NULL AFTER `meet_client_secret`;");

        mysqli_query($connection, "ALTER TABLE `appointments` ADD `is_start` VARCHAR(255) NULL DEFAULT '0' AFTER `pay_info`;");

        mysqli_query($connection, "ALTER TABLE `appointments` ADD `host_url` VARCHAR(255) NULL AFTER `is_start`, ADD `join_url` VARCHAR(255) NULL AFTER `host_url`, ADD `zoom_password` VARCHAR(255) NULL AFTER `join_url`;");

        mysqli_query($connection, "ALTER TABLE `appointments` ADD `duration` VARCHAR(255) NULL AFTER `time`;");

        mysqli_query($connection, "ALTER TABLE `users` ADD `enable_iyzico` INT NULL DEFAULT '0' AFTER `flutterwave_secret_key`, ADD `iyzico_api_key` VARCHAR(255) NULL AFTER `enable_iyzico`, ADD `iyzico_secret_key` VARCHAR(255) NULL AFTER `iyzico_api_key`;");

        mysqli_query($connection, "ALTER TABLE `settings` ADD `enable_iyzico` INT NULL DEFAULT '0' AFTER `flutterwave_secret_key`, ADD `iyzico_api_key` VARCHAR(255) NULL AFTER `enable_iyzico`, ADD `iyzico_secret_key` VARCHAR(255) NULL AFTER `iyzico_api_key`;");

        mysqli_query($connection, "ALTER TABLE `settings` ADD `iyzico_mode` VARCHAR(155) NOT NULL DEFAULT 'sandbox' AFTER `iyzico_secret_key`;");

        mysqli_query($connection, "ALTER TABLE `users` ADD `iyzico_mode` VARCHAR(155) NOT NULL DEFAULT 'sandbox' AFTER `iyzico_secret_key`;");

        mysqli_query($connection, "UPDATE `country` SET `currency_symbol` = '₺' WHERE `country`.`id` = 172;");

        mysqli_query($connection, "ALTER TABLE `plan_coupons_apply` ADD `plan_id` VARCHAR(255) NULL AFTER `coupon_id`, ADD `plan_type` VARCHAR(255) NULL AFTER `plan_id`;");

        mysqli_query($connection, "ALTER TABLE `working_time` ADD `staff_id` VARCHAR(255) NULL DEFAULT '0' AFTER `user_id`;");


        // import database table
        $query = '';
          $sqlScript = file('sql/email_templates.sql');
          foreach ($sqlScript as $line) {
            
            $startWith = substr(trim($line), 0 ,2);
            $endWith = substr(trim($line), -1 ,1);
            
            if (empty($line) || $startWith == '--' || $startWith == '/*' || $startWith == '//') {
              continue;
            }
              
            $query = $query . $line;
            if ($endWith == ';') {
              mysqli_query($connection, $query) or die('<div class="error-response sql-import-response">Problem in executing the SQL query <b>' . $query. '</b></div>');
              $query= '';   
            }
        }

        
        mysqli_query($connection, "INSERT INTO `lang_values` (`type`, `label`, `keyword`, `english`) VALUES
        ('user', 'How many times can the code be utilized?', 'how-many-times-can-the-code-be-utilized', 'How many times can the code be utilized?'),
        ('user', 'Meeting', 'meeting', 'Meeting'),
        ('user', 'Defaul Metting', 'defaul-metting', 'Defaul Metting'),
        ('user', 'Create Zoom App', 'create-zoom-app', 'Create Zoom App'),
        ('user', 'Zoom Intigration Docs', 'zoom-intigration-docs', 'Zoom Intigration Docs'),
        ('user', 'Zoom Account Id', 'zoom-account-id', 'Zoom Account Id'),
        ('user', 'Zoom Client Id', 'zoom-client-id', 'Zoom Client Id'),
        ('user', 'Zoom Client Secret', 'zoom-client-secret', 'Zoom Client Secret'),
        ('user', 'Check API Connection', 'check-api-connection', 'Check API Connection'),
        ('user', 'Google Meet Settings', 'google-meet-settings', 'Google Meet Settings'),
        ('user', 'Meet Intigration Docs', 'meet-intigration-docs', 'Meet Intigration Docs'),
        ('user', 'Meet Client Id', 'meet-client-id', 'Meet Client Id'),
        ('user', 'Meet Client Secret', 'meet-client-secret', 'Meet Client Secret'),
        ('user', 'Meet Redirect URL', 'meet-redirect-url', 'Meet Redirect URL'),
        ('user', 'Start Meeting', 'start-meeting', 'Start Meeting'),
        ('user', 'Create Meeting', 'create-meeting', 'Create Meeting'),
        ('user', 'Cancel Meeting', 'cancel-meeting', 'Cancel Meeting'),
        ('user', 'Join Meeting', 'join-meeting', 'Join Meeting'),
        ('user', 'send notify mail to user for joining meeting', 'send-notify-mail-to-user-for-joining-meeting', 'Send notify mail to customer for joining meeting'),
        ('user', 'Not started yet', 'not-started-yet', 'Not started yet'),
        ('user', 'Meeting password', 'meeting-password', 'Meeting password'),
        ('user', 'Zoom API', 'zoom-api', 'Zoom API'),
        ('user', 'Google Meet API', 'google-meet-api', 'Google Meet API'),
        ('admin', 'Subject', 'subject', 'Subject'),
        ('admin', 'Variables', 'variables', 'Variables'),
        ('admin', 'Body', 'body', 'Body'),
        ('admin', 'Email Template settings', 'email-template-settings', 'Email Template settings'),
        ('user', 'Email Templates', 'email-templates', 'Email Templates'),
        ('user', 'Adult', 'adult', 'Adult'),
        ('user', 'Family', 'family', 'Family'),
        ('user', 'Children', 'children', 'Children'),
        ('user', 'Youth', 'youth', 'Youth'),
        ('user', 'Group', 'group', 'Group'),
        ('user', 'Seconds', 'seconds', 'Seconds'),
        ('user', 'Ticket remaining', 'ticket-remaining', 'Ticket remaining'),
        ('user', 'Ticket per person', 'ticket-per-buyer', 'Ticket per person');");

            
      /* close connection */
      mysqli_close($connection);

      $redir = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
      $redir .= "://" . $_SERVER['HTTP_HOST'];
      $redir .= str_replace(basename($_SERVER['SCRIPT_NAME']), "", $_SERVER['SCRIPT_NAME']);
      $redir = str_replace('updates/v2.7/', '', $redir);
      header("refresh:5;url=" . $redir);
      $success = 1;
    }



}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aoxio &bull; Update Installer</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/libs/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:400,500,600,700&display=swap" rel="stylesheet">
    <script src="assets/js/jquery-1.12.4.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="container">
        <div class="row">
            <div class="col-md-8 col-sm-12 col-md-offset-2">

                <div class="row">
                    <div class="col-sm-12 logo-cnt">
                        <p>
                           <img src="assets/img/logo.png" alt="">
                       </p>
                       <h1>Welcome to the Update Installer</h1>
                   </div>
               </div>

               <div class="row">
                <div class="col-sm-12">

                    <div class="install-box">

                        <div class="steps">
                            <div class="step-progress">
                                <div class="step-progress-line" data-now-value="100" data-number-of-steps="3" style="width: 100%;"></div>
                            </div>
                            <div class="step" style="width: 50%">
                                <div class="step-icon"><i class="fa fa-arrow-circle-right"></i></div>
                                <p>Start</p>
                            </div>
                            <div class="step active" style="width: 50%">
                                <div class="step-icon"><i class="fa fa-database"></i></div>
                                <p>Database</p>
                            </div>
                        </div>

                        <div class="messages">
                            <?php if (isset($message)) { ?>
                            <div class="alert alert-danger">
                                <strong><?php echo htmlspecialchars($message); ?></strong>
                            </div>
                            <?php } ?>
                            <?php if (isset($success)) { ?>
                            <div class="alert alert-success">
                                <strong>Completing Updates ... <i class="fa fa-spinner fa-spin fa-2x fa-fw"></i> Please wait 5 second </strong>
                            </div>
                            <?php } ?>
                        </div>

                        <div class="step-contents">
                            <div class="tab-1">
                                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                                    <div class="tab-content">
                                        <div class="tab_1">
                                            <h1 class="step-title">Database</h1>
                                            <div class="form-group">
                                                <label for="email">Host</label>
                                                <input type="text" class="form-control form-input" name="db_host" placeholder="Host"
                                                value="<?php echo isset($_SESSION["db_host"]) ? $_SESSION["db_host"] : 'localhost'; ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="email">Database Name</label>
                                                <input type="text" class="form-control form-input" name="db_name" placeholder="Database Name" value="<?php echo @$_SESSION["db_name"]; ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="email">Username</label>
                                                <input type="text" class="form-control form-input" name="db_user" placeholder="Username" value="<?php echo @$_SESSION["db_user"]; ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="email">Password</label>
                                                <input type="password" class="form-control form-input" name="db_password" placeholder="Password" value="<?php echo @$_SESSION["db_password"]; ?>">
                                            </div>

                                        </div>
                                    </div>

                                    <div class="buttons">
                                        <a href="index.php" class="btn btn-success btn-custom pull-left">Prev</a>
                                        <button type="submit" name="btn_admin" class="btn btn-success btn-custom pull-right">Finish</button>
                                    </div>
                                </form>
                            </div>
                        </div>


                    </div>
                </div>
            </div>


        </div>


    </div>


</div>

<?php

unset($_SESSION["error"]);
unset($_SESSION["success"]);

?>

</body>
</html>

