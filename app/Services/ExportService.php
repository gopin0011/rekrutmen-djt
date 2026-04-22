<?php

namespace App\Services;

use Twilio\Rest\Client;

class ExportService {
    public function onePersonAppApproval()
    {
        $array = [];
        // lg 5
        $array[3][10] = ['corp' => 2, 'dept' => 24];
        $array[3][22] = ['corp' => 2, 'dept' => 24];
        $array[3][37] = ['corp' => 2, 'dept' => 24];
        $array[3][9] = ['corp' => 2, 'dept' => 9];
        $array[3][14] = ['corp' => 2, 'dept' => 14];
        $array[3][33] = ['corp' => 2, 'dept' => 33];

        // alper
        $array[1][10] = ['corp' => 1, 'dept' => 8];
        $array[1][11] = ['corp' => 1, 'dept' => 8];
        $array[1][12] = ['corp' => 1, 'dept' => 8];
        $array[1][13] = ['corp' => 1, 'dept' => 8];
        $array[1][15] = ['corp' => 1, 'dept' => 8];
        $array[1][16] = ['corp' => 1, 'dept' => 8];
        $array[1][18] = ['corp' => 1, 'dept' => 8];
        $array[1][25] = ['corp' => 1, 'dept' => 8];
        $array[1][14] = ['corp' => 2, 'dept' => 14];
        $array[1][9] = ['corp' => 1, 'dept' => 9];
        $array[1][33] = ['corp' => 2, 'dept' => 33];

        // lg
        $array[2][20] = ['corp' => 2, 'dept' => 8];
        $array[2][22] = ['corp' => 2, 'dept' => 8];
        $array[2][21] = ['corp' => 2, 'dept' => 8];
        $array[2][14] = ['corp' => 2, 'dept' => 14];
        $array[2][9] = ['corp' => 2, 'dept' => 9];
        $array[2][33] = ['corp' => 2, 'dept' => 33];

        /* untuk gudang ada tambahan id_gudang di tabel user
        jika di set, merujuk ke employes dengan id gudang yg di kelola */

        return $array;
    }

    public function sendNotif($number, $text)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target' => $number,
                'message' => $text,
                'countryCode' => '62', //optional
                // 'url' => 'https://md.fonnte.com/images/logo-dashboard.png', 
                // 'filename' => 'my-file.pdf',
            ),
            CURLOPT_HTTPHEADER => array(
                'Authorization: '.env('FONNTE_TOKEN') //change TOKEN to your actual token
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        return $response;
    }


/**
 * Make a request to API KirimWA.id
 *
 * @param Array $params
 * @return Array
 * @throws Exception
 */
function apiKirimWaRequest(array $params) {
    $httpStreamOptions = [
      'method' => $params['method'] ?? 'GET',
      'header' => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . ($params['token'] ?? '')
      ],
      'timeout' => 15,
      'ignore_errors' => true
    ];
  
    if ($httpStreamOptions['method'] === 'POST') {
      $httpStreamOptions['header'][] = sprintf('Content-Length: %d', strlen($params['payload'] ?? ''));
      $httpStreamOptions['content'] = $params['payload'];
    }
  
    // Join the headers using CRLF
    $httpStreamOptions['header'] = implode("\r\n", $httpStreamOptions['header']) . "\r\n";
  
    $stream = stream_context_create(['http' => $httpStreamOptions]);
    $response = file_get_contents($params['url'], false, $stream);
  
    // Headers response are created magically and injected into
    // variable named $http_response_header
    $httpStatus = $http_response_header[0];
  
    preg_match('#HTTP/[\d\.]+\s(\d{3})#i', $httpStatus, $matches);
  
    if (! isset($matches[1])) {
      throw new Exception('Can not fetch HTTP response header.');
    }
  
    $statusCode = (int)$matches[1];
    if ($statusCode >= 200 && $statusCode < 300) {
      return ['body' => $response, 'statusCode' => $statusCode, 'headers' => $http_response_header];
    }
  
    throw new Exception($response, $statusCode);
  }

    public function kirimWA($number, $text)
    {
        try {
            $reqParams = [
              'token' => getenv('API_TOKEN'),
              'url' => 'https://api.kirimwa.id/v1/messages',
              'method' => 'POST',
              'payload' => json_encode([
                'message' => $text,
                'phone_number' => $number,
                'message_type' => 'text',
                'device_id' => 'iphone-x-pro'
              ])
            ];
          
            $response = $this->apiKirimWaRequest($reqParams);
            echo $response['body'];
          } catch (Exception $e) {
            print_r($e);
          }
    }

    public function vonAgeWA($to, $message)
    {
      // Data in JSON format
      $to = substr_replace($to, '62', strpos($to, '0'), strlen('0'));

      $data = array(
        "from" => "14157386102",
        "to" => $to,
        "message_type" => "text",
        "text" => $message,
        "channel" => "whatsapp"
      );

      $payload = json_encode($data);

      // Prepare new cURL resource
      $ch = curl_init('https://messages-sandbox.nexmo.com/v1/messages');
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
      // Set HTTP Header for POST request
      curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Accept: application/json')
      );
      curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
      curl_setopt($ch, CURLOPT_USERPWD, '245e0f9b:uwLEu7DGlODO1MEg');

      curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);


      // Submit the POST request
      $result = curl_exec($ch);

      // Close cURL session handle
      curl_close($ch);

      return json_decode($result);
    }

    public function twilioWA($from, $to, $text)
    {
        try{
            $twilio = new Client(config('services.twilio.sid'), config('services.twilio.token'));

            $to = substr_replace($to, '+62', strpos($to, '0'), strlen('0'));

            // dd($to);
            return $twilio->messages->create('whatsapp:' . $to, [
                "from" => 'whatsapp:+6287792540641',
                "body" => $text
            ]);

  //           $sid = env('TWILIO_AUTH_SID');
  //           $token = env('4071fe200532d6159fa1c4d9504e2529');

  //           $twilio = new Client($sid, $token);

  //           $message = $twilio->messages
  //  ->create("whatsapp:".$to,
  //      [
  //          "body" => "Your ice-cream code is ",
  //          "from" => "whatsapp:".env('TWILIO_WHATSAPP_FROM')
  //      ]
  //  );

// print($message->sid);

            print($message->sid);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

}