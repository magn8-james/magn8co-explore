<?php
use Aura\Session\SessionFactory;
$session_factory = new SessionFactory;
$session = $session_factory->newInstance($_COOKIE);