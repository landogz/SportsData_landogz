<?php
/**
 * RequestResponse Library
 *
 * @author ADT
 */

namespace App\Libraries;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Guzzle\Http\Exception\ClientErrorResponseException;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Exception\BadResponseException;
// use Goutte\Client as CrawlerClient;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RequestResponse 
{
    public function __construct(){
        $this->client = new \GuzzleHttp\Client();
    }
}
