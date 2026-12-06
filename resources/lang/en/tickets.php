<?php

return [
    'button' => 'Support',
    'heading' => 'Report an issue',
    'submit' => 'Send ticket',

    'fields' => [
        'title' => 'Title',
        'description' => 'Description',
        'priority' => 'Priority',
        'screenshot_mode' => 'Screenshot',
        'screenshots' => 'Upload screenshots',
    ],

    'modes' => [
        'element' => 'Select an area',
        'upload' => 'Upload images',
        'none' => 'No screenshot',
    ],

    'element' => [
        'pick' => 'Pick an element',
        'clear' => 'Clear',
        'hint' => 'Click Pick an element, then click the part of the page to capture. Press Esc to cancel.',
    ],

    'capture' => [
        'remove' => 'Remove',
    ],

    'priorities' => [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'critical' => 'Critical',
    ],

    'help' => [
        'screenshots' => 'Up to 5 images (PNG, JPEG or WebP), 2 MB each, 3.5 MB combined.',
    ],

    'success' => [
        'title' => 'Ticket created',
        'body' => 'Your ticket number is :number.',
    ],

    'errors' => [
        'failed' => 'The ticket could not be sent',
        'validation' => 'Please check the highlighted fields.',
        'not_configured' => 'Ticket reporting is not configured. Set TMS_TICKETS_URL and TMS_TICKETS_TOKEN.',
        'unreachable' => 'The ticket system could not be reached. Please try again later.',
        'unauthorized' => 'The ticket system rejected this application token.',
        'payload_too_large' => 'The ticket is too large. Remove some screenshots and try again.',
        'rate_limited' => 'Too many tickets were sent recently. Please wait a moment.',
        'server' => 'The ticket system had an internal error. Please try again later.',
        'generic' => 'The ticket system returned an unexpected response (:status).',
        'too_many_screenshots' => 'You can attach at most :max screenshots.',
        'invalid_type' => 'Screenshots must be PNG, JPEG or WebP images.',
        'file_too_large' => 'Each screenshot must be 2 MB or smaller.',
        'total_too_large' => 'Screenshots together must be 3.5 MB or smaller.',
        'capture_failed' => 'The selected area could not be captured. Try another element.',
    ],

    'tabs' => [
        'new' => 'New ticket',
        'mine' => 'My tickets',
    ],

    'my_tickets' => [
        'empty' => 'You have not submitted any tickets yet.',
        'open' => 'Open',
        'back' => 'Back to my tickets',
        'previous' => 'Previous',
        'next' => 'Next',
        'page' => 'Page :current of :last',
        'updated' => 'Updated :time',
        'support' => 'Support',
        'you' => 'You',
        'no_comments' => 'No public comments yet.',
        'reply_label' => 'Add a reply',
        'comments_count' => ':count public comments',
        'reply_placeholder' => 'Type your message here...',
        'cancel' => 'Cancel',
        'table' => [
            'ticket' => 'Ticket',
            'title' => 'Title',
            'status' => 'Status',
            'updated' => 'Updated',
            'actions' => 'Actions',
        ],
        'reply_send' => 'Send reply',
        'reply_sent' => 'Your reply was sent.',
        'reply_required' => 'Please write a reply before sending.',
        'reply_closed' => 'This ticket is closed. Replies are no longer accepted.',
    ],

    'statuses' => [
        'open' => 'Open',
        'triaged' => 'Triaged',
        'pushed_to_pms' => 'In progress',
        'in_progress' => 'In progress',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
    ],
];
