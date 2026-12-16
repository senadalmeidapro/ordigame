<h1>Une réponse à votre demande</h1>

<p>Bonjour {{ $message->ticket->user->display_name }},</p>
<p>Notre équipe a répondu à votre demande concernant « {{ $message->ticket->subject }} ».</p>

<blockquote>{!! nl2br(e($message->body)) !!}</blockquote>

<p>Vous pouvez répondre directement à ce courriel si vous souhaitez poursuivre l’échange.</p>
