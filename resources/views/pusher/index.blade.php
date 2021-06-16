<!DOCTYPE html>
<head>
    <title>Pusher Test</title>
    <script src="https://js.pusher.com/4.4/pusher.min.js"></script>
    <script>

        // Enable pusher logging - don't include this in production
        Pusher.logToConsole = true;

        var pusher =new Pusher('781ff83f626e7564124b', {
            cluster: 'ap2',
            authEndpoint: 'http://18.204.5.62:8070/api/v2/pusher/auth'
            //authEndpoint: 'http://localhost/done-app-v1/public/api/v2/pusher/auth'
        });
        var presenceChannelCurrent = pusher.subscribe('private-ltech');
        console.log('TEST'+pusher);
        presenceChannelCurrent.bind('pusher:subscription_succeeded', function() {
            console.log(' has successfully subscribed to the Pusher Presence Channel - My App');
        });

        presenceChannelCurrent.bind('client-ltech-event', function(data) {
            alert(JSON.stringify(data));
        });


    </script>
</head>
<body>
<h1>Pusher Test</h1>
<p>
    Try publishing an event to channel <code>my-channel</code>
    with event name <code>my-event</code>.
</p>
</body>