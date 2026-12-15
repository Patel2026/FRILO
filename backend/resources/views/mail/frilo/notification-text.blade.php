{!! $heading !!}

{!! $greeting ?: 'Bonjour,' !!}

@foreach ($introLines as $line)
{!! $line !!}

@endforeach
@if ($actionText && $actionUrl)
{!! $actionText !!}
{!! $actionUrl !!}

@endif
@foreach ($outroLines as $line)
{!! $line !!}

@endforeach
{!! $salutation ?: 'L’équipe FRILO' !!}
@if ($actionText && $actionUrl)

Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur.
{!! $actionUrl !!}
@endif
