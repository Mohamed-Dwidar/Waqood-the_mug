<?php
defined('BASEPATH') or exit('No direct script access allowed');
require dirname(__FILE__) . '/vendor/autoload.php';

use Mailgun\Mailgun;

class MyMailgun
{

    public function send_now($from = '', $to = '', $subject = '', $msg_text = '', $msg_html = '')
    {
        # Instantiate the client.
        //        $mgClient = new Mailgun('key-3179bf7f20b8463bd04205eefdbe538f');
        //        $domain = "sandbox6aa35d1ff44d460f94c8d9ca1fa3b95c.mailgun.org";

        // # First, instantiate the SDK with your API credentials
        // $mg = Mailgun::create('key-5ba587bf5eace3f3975557a039c33de6');

        // # Now, compose and send your message.
        // return $mg->messages()->send(
        //     'mg.themug.co',
        //     [
        //         'from' => $from,
        //         'to' => $to,
        //         'subject' => $subject,
        //         'text' => $msg_text,
        //         'html' => $msg_html
        //     ]


        # First, instantiate the SDK with your API credentials
        // $mg = Mailgun::create('key-72803e00879a59efc8930f330d73e2b7');
        $mg = Mailgun::create('key-5ba587bf5eace3f3975557a039c33de6');

        # Now, compose and send your message.
        return $mg->messages()->send(
            'mg.themug.co',
            [
                'from' => $from,
                'to' => $to,
                'subject' => $subject,
                'text' => $msg_text,
                'html' => $msg_html
            ]
        );
    }
}
