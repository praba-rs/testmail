<?php

require("mail.php");
$m = new TicketOiocMailer();
$m->sendMail();