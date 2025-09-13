<?php

namespace App\Helpers;

use Webklex\PHPIMAP\Message;

final class HostingerMailParse
{
    public static function parseMail(Message $message)
    {
        $from = $message->getFrom()[0]->mail ?? null;
        $fromName = $message->getFrom()[0]->personal ?? null;

        $to = collect($message->getTo()->toArray())->map(function ($addr) {
            return [
                'email' => $addr->mail,
                'name' => $addr->personal,
            ];
        })->values()->all();

        $cc = collect($message->getCc()->toArray())->map(function ($addr) {
            return [
                'email' => $addr->mail,
                'name' => $addr->personal,
            ];
        })->values()->all();

        $bcc = collect($message->getBcc()->toArray())->map(function ($addr) {
            return [
                'email' => $addr->mail,
                'name' => $addr->personal,
            ];
        })->values()->all();

        $subject = null;
        $subjectAttr = $message->getSubject();
        if (is_string($subjectAttr)) {
            $subject = $subjectAttr;
        } elseif ($subjectAttr instanceof \Webklex\PHPIMAP\Attribute) {
            $subject = (string) $subjectAttr;
        } elseif ($message->getHeader()->get('subject')) {
            $subject = $message->getHeader()->get('subject');
        }

        $date = null;
        $dateAttr = $message->getDate();

        if ($dateAttr instanceof \Carbon\Carbon || $dateAttr instanceof \DateTimeInterface) {
            // Safe to format
            $date = $dateAttr->format('Y-m-d H:i:s');
        } elseif (is_string($dateAttr)) {
            try {
                $dt = new \DateTime($dateAttr);
                $date = $dt->format('Y-m-d H:i:s');
            } catch (\Exception $e) {
                $date = null;
            }
        } else {
            // fallback to raw header
            $rawHeader = $message->getHeader();
            if ($rawHeader) {
                $headerDate = $rawHeader->get('date');
                if (!empty($headerDate)) {
                    try {
                        $dt = new \DateTime($headerDate);
                        $date = $dt->format('Y-m-d H:i:s');
                    } catch (\Exception $e) {
                        $date = null;
                    }
                }
            }
        }

        $attachments = [];
        foreach ($message->getAttachments() as $attachment) {
            $attachments[] = [
                'name' => $attachment->getName(),
                'size' => $attachment->getSize(),
                'type' => $attachment->getMimeType(),
            ];
        }

        return [
            'uid' => $message->getUid(),
            'subject' => $subject,
            'from' => $from,
            'from_name' => $fromName,
            'to' => $to,
            'cc' => $cc,
            'bcc' => $bcc,
            'date' => $date,
            'raw_header' => $message->getHeader(),
            'body' => $message->getHTMLBody() ?? $message->getTextBody(),
            'attachments' => $attachments,
        ];
    }

    public static function getSummary(Message $message)
    {
        $from = $message->getFrom()[0]->mail ?? null;
        $fromName = $message->getFrom()[0]->personal ?? null;

        $subject = null;
        $subjectAttr = $message->getSubject();
        if (is_string($subjectAttr)) {
            $subject = $subjectAttr;
        } elseif ($subjectAttr instanceof \Webklex\PHPIMAP\Attribute) {
            $subject = (string) $subjectAttr;
        } elseif ($message->getHeader()->get('subject')) {
            $subject = $message->getHeader()->get('subject');
        }

        $date = null;
        $dateAttr = $message->getDate();

        if ($dateAttr instanceof \Carbon\Carbon || $dateAttr instanceof \DateTimeInterface) {
            // Safe to format
            $date = $dateAttr->format('Y-m-d H:i:s');
        } elseif (is_string($dateAttr)) {
            try {
                $dt = new \DateTime($dateAttr);
                $date = $dt->format('Y-m-d H:i:s');
            } catch (\Exception $e) {
                $date = null;
            }
        } else {
            // fallback to raw header
            $rawHeader = $message->getHeader();
            if ($rawHeader) {
                $headerDate = $rawHeader->get('date');
                if (!empty($headerDate)) {
                    try {
                        $dt = new \DateTime($headerDate);
                        $date = $dt->format('Y-m-d H:i:s');
                    } catch (\Exception $e) {
                        $date = null;
                    }
                }
            }
        }

        $flags = $message->getFlags();

        return [
            'uid' => $message->getUid(),
            'subject' => $subject,
            'from' => $from,
            'from_name' => $fromName,
            'date' => $date,
            'flags' => $flags,
        ];
    }
}
