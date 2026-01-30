<?php
if (isset($_POST["submit"])) {

    // CAPTCHA check (compare user input with hidden CAPTCHA answer)
    if (isset($_POST["captcha"]) && $_POST["captcha"] == $_POST["captcha_answer"]) {
        // CAPTCHA is correct, continue with form processing

        // Collecting form input data
        $name = $_POST["name"];
        $email = $_POST["email"];
        $phone = $_POST["phone"];
        $message = $_POST["message"];

        // Email details
        $from = "info@naraengg.com";
        $to = "info@naraengg.com";
        $subject = "ritikroshancr7@gmail.com ENQUIRY NOW BY $email";


        // Email content in HTML
        $msg = '
        <html>
        <head>
        </head>
        <body>
        <div style="background-color:#2c559a; color:white; text-align:center; font-size:30px;">
        <p>Contact Us Enquiry</p>
        <h3>NARAENGG</h3>
        </div>
        <table cellspacing="4" cellpadding="4" border="1" align="center">
        <tr>
        <td align="center">NAME</td>
        <td align="center">' . $name . '</td>
        </tr>
        <tr>
        <td align="center">EMAIL</td>
        <td align="center">' . $email . '</td>
        </tr>
        <tr>
        <td align="center">PHONE</td>
        <td align="center">' . $phone . '</td>
        </tr>
        <tr>
        <td align="center">MESSAGE</td>
        <td align="center">' . $message . '</td>
        </tr>
        </table>
        </body>
        </html>';

        // Email headers
        $headers  = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=iso-8859-1" . "\r\n";
        $headers .= "From: " . $from . "\r\n";

        // Send the email
        if (mail($to, $subject, $msg, $headers)) {
             echo "<script>alert('thank for enquiry.');</script>";
            echo "<script>window.location.href='index.html';</script>";
        } else {
            echo "<script>alert('Failed to send your enquiry. Please try again.');</script>";
        }
    } else {
        // CAPTCHA was incorrect
        echo "<script>alert('Incorrect CAPTCHA. Please try again.');</script>";
        echo "<script>window.location.href='index.html';</script>";
    }
}
?>
