<?php

declare(strict_types=1);

use OCP\Util;

Util::addStyle(OCA\HelloWorld\AppInfo\Application::APP_ID, 'main');
?>
    <myPageContent>
        <?php
        if (
            isset($_GET['getParameter']) &&
            $_GET['getParameter'] !== ''
        ) {
            // Display the message if it is specified
            echo '<myHeader>' .
                $_GET['getParameter'] .
                '</myHeader>';
            // Display a reset button
            $submitGetParameter = '';
            $buttonText = 'Reset';
        } else {
            // If no get parameters were specified, display
            // a button that when clicked, reloads the page
            // with the get parameter:
            // myMessage => "Hello World!?"
            echo '<myHeader>Press the button!</myHeader>';
            // Display a "Click me" button
            $submitGetParameter = 'Hello World!?';
            $buttonText = 'Click Me';
        }
        ?>
        <!-- Display the button -->
        <form method="GET" action="">
            <button type="submit" name="getParameter" value="<?php echo $submitGetParameter; ?>">
                <?php echo $buttonText; ?>
            </button>
        </form>
    </myPageContent>
