<h1>Nouveau message depuis OrdiGame</h1>

<p><strong>Nom :</strong> {{ $senderName }}</p>
<p><strong>Adresse e-mail :</strong> <a href="mailto:{{ $senderEmail }}">{{ $senderEmail }}</a></p>
<p><strong>Sujet :</strong> {{ $requestSubject }}</p>

<h2>Message</h2>
<p>{!! nl2br(e($body)) !!}</p>
