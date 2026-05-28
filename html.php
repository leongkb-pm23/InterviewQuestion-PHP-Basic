<?php
/**
 * This file shows the form for the user.
 * It also loads the script for checking the username.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Verification</title>
    <style>
        /* This helps all box sizes stay neat. */
        * {
            box-sizing: border-box;
        }

        /* This puts the box in the middle of the page. */
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 34px 8px;
            background: #ffffff;
            color: #000000;
            font-family: "Times New Roman", Times, serif;
        }

        /* This is the main box for the form. */
        .panel {
            width: 100%;
            max-width: 423px;
            min-height: 241px;
            padding: 16px 14px 34px;
            border: 2px solid #6d6d6d;
            background: #ffffff;
        }

        /* This keeps the label and input in one line. */
        .form-row {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 14px;
        }

        /* Make the label bigger and easier to see. */
        label {
            font-size: 27px;
            line-height: 1;
            white-space: nowrap;
        }

        /* This styles the input box. */
        input[type="text"] {
            width: 238px;
            height: 56px;
            padding: 8px 14px;
            border: 2px solid #6d6d6d;
            font-size: 22px;
            font-family: "Times New Roman", Times, serif;
        }

        /* Remove the default browser focus line. */
        input[type="text"]:focus {
            outline: none;
        }

        /* This is the green submit button. */
        #btn-submit {
            display: block;
            width: 167px;
            height: 48px;
            margin: 0 0 34px 216px;
            border: none;
            background: #75b748;
            color: #ffffff;
            font-size: 24px;
            font-family: "Times New Roman", Times, serif;
            cursor: pointer;
        }

        /* Change button color a bit when mouse is on it. */
        #btn-submit:hover {
            background: #68a73d;
        }

        /* This area shows the message below the button. */
        #message {
            margin-left: 18px;
            font-size: 28px;
            line-height: 1.3;
        }

        /* Green color for the hint and correct result. */
        #message.hint,
        #message.success {
            color: #34c759;
        }

        /* Red color for wrong input. */
        #message.error {
            color: #ff3b30;
        }

        /* This makes the layout better on small screens. */
        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .panel {
                min-height: auto;
                padding: 16px;
            }

            .form-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            label {
                font-size: 24px;
            }

            input[type="text"] {
                width: 100%;
                height: 52px;
            }

            #btn-submit {
                width: 100%;
                margin: 0 0 24px;
            }

            #message {
                margin-left: 0;
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<div class="panel">
    <!-- This row has the label and input box. -->
    <div class="form-row">
        <label for="username">User Name:</label>
        <input type="text" id="username" autocomplete="off">
    </div>

    <!-- Click this button to check the username. -->
    <button id="btn-submit">Submit</button>

    <!-- This message shows the result or guide text. -->
    <div id="message" class="hint">Key in username and click submit</div>
</div>

<!-- jQuery helps the script handle click and ajax. -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- This is my javascript file for the checking part. -->
<script src="verify_ajax.js"></script>

</body>
</html>
