<?php
enum HttpMethod: string {
  case Get = 'GET';
  case Post = 'POST';
  case Patch = 'PATCH';
  case Put = 'PUT';
  case Delete = 'DELETE';
}

function supabaseRequest(string $endpoint, HttpMethod $method, array $params, $body = null) {
  $envFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
  $env = [];
  if (file_exists($envFile)) {
    $env = parse_ini_file($envFile);
    foreach ($env as $key => $value) {
      putenv($key . '=' . $value);
    }
  } else {
    $env = getenv();
    $_ENV = [...$_ENV, ...$env];
  }
  $url = getenv('PROJECT_URL') . '/rest/v1/' . $endpoint . '?' . http_build_query($params);
  $apiKey = getenv('SUPABASE_SERVICE_ROLE_KEY');

  $ch = curl_init($url);

  curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => $method->value,
    CURLOPT_HTTPHEADER => [
      'apikey: ' . $apiKey,
      'Authorization: Bearer ' . $apiKey,
      'Content-Type: application/json',
      'Prefer: return=representation'
    ],
    CURLOPT_CAINFO => __DIR__ . '/../cacert-2026-09-25.pem'
  ]);
  if ($body !== null) {
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
  }

  $response = curl_exec($ch);
  echo $url;
  file_put_contents('./debug.log', $response);
  return json_decode($response, true);
}

function EQUALS(string $equalValue) {
  return _supabaseFilter('eq', $equalValue);
}

function NOT_EQUALS(string $value) {
  return _supabaseFilter('neq', $value);
}

function GREATER_THAN(string $value) {
  return _supabaseFilter('gt', $value);
}

function GREATER_THAN_OR_EQUAL(string $value) {
  return _supabaseFilter('gte', $value);
}

function LESS_THAN(string $value) {
  return _supabaseFilter('lt', $value);
}

function LESS_THAN_OR_EQUAL(string $value) {
  return _supabaseFilter('lte', $value);
}

function LIKE(string $value) {
  return _supabaseFilter('like', $value);
}

function ILIKE(string $value) {
  return _supabaseFilter('ilike', $value);
}

function FULL_TEXT_SEARCH(string $value) {
  return _supabaseFilter('fts', $value);
}

function PLAIN_FULL_TEXT_SEARCH(string $value) {
  return _supabaseFilter('plfts', $value);
}

function PHRASE_FULL_TEXT_SEARCH(string $value) {
  return _supabaseFilter('phfts', $value);
}
function NOT_FILTER(string $filter) {
  return 'not.' . $filter;
}

function _supabaseFilter(string $operator, string $value): string {
  return $operator . '.' . $value;
}
