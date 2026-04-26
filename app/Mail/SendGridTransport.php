<?php

namespace App\Mail;

use Illuminate\Mail\Transport\Transport;
use Swift_Mime_SimpleMessage;
use Swift_Events_EventListener;
use Swift_Events_CommandEvent;
use Swift_Events_ResponseEvent;
use Swift_TransportException;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\ClientException;

class SendGridTransport extends Transport
{
    protected $client;
    protected $apiKey;
    protected $endpoint = 'https://api.sendgrid.com/v3/mail/send';

    public function __construct(ClientInterface $client, $apiKey)
    {
        $this->client = $client;
        $this->apiKey = $apiKey;
    }

    public function send(Swift_Mime_SimpleMessage $message, &$failedRecipients = null)
    {
        $this->beforeSendPerformed($message);

        $payload = $this->buildPayload($message);

        try {
            $response = $this->client->post($this->endpoint, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => $payload,
            ]);

            $this->sendPerformed($message);

            return $response->getStatusCode() === 202 ? 1 : 0;
        } catch (ClientException $e) {
            throw new Swift_TransportException(
                'Unable to send email with SendGrid: ' . $e->getMessage(),
                $e->getCode(),
                $e
            );
        }
    }

    protected function buildPayload(Swift_Mime_SimpleMessage $message)
    {
        $from = $message->getFrom();
        $to = $message->getTo();
        $subject = $message->getSubject();
        $body = $message->getBody();

        return [
            'personalizations' => [
                [
                    'to' => array_map(function ($email, $name) {
                        return ['email' => $email, 'name' => $name];
                    }, array_keys($to), $to),
                    'subject' => $subject,
                ],
            ],
            'from' => [
                'email' => key($from),
                'name' => current($from),
            ],
            'content' => [
                [
                    'type' => 'text/html',
                    'value' => $body,
                ],
            ],
        ];
    }

    public function registerPlugin(Swift_Events_EventListener $plugin)
    {
        // Not implemented
    }

    public function isStarted()
    {
        return true;
    }

    public function start()
    {
        // Not implemented
    }

    public function stop()
    {
        // Not implemented
    }
}
