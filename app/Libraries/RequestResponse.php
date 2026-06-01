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

use App\Models\ApiDetails;
class RequestResponse 
{
    public function __construct()
    {
        set_time_limit(0);
        $this->client = new \GuzzleHttp\Client([
            'connect_timeout' => 8,
            'timeout'         => 30,
        ]);
    }

    /**
     *==========================================================
     * Get Request Function
     *==========================================================
     * This function served as the utility for retrieving info or
     * data from the specific url and return the response from that url
     * @return response data
     */
    public function get_request($url, $headers = array())
    {
        // Try to connect
        try {
            
            $response = $this->client->get($url, $headers);

        } catch(\Exception $e) {
            $this->logConnectionFailure($url, $e);

            return false;
        }
        
        // Return response if we've connected
        return $response;
    }

    /**
     *==========================================================
     * Post Request Function
     *==========================================================
     * This function served as the utility for retrieving info or
     * data from the specific url and return the response from that url
     * @return response data
     */
    public function post_request($url, $headers = array())
    {
        // Try to connect
        try {
            
            $response = $this->client->post($url, $headers);

        } catch(\Exception $e) {
            $this->logConnectionFailure($url, $e);

            return false;
        }
        
        // Return response if we've connected
        return $response;
    }

    /**
     * Log API failures without aborting artisan when storage/logs is not writable (ec2-user vs www-data).
     */
    protected function logConnectionFailure(string $url, \Throwable $e): void
    {
        try {
            Log::error('Failed to connect: '.$url.' : '.$e);
        } catch (\Throwable $logError) {
            error_log('Failed to connect: '.$url.' : '.$e.' (log write failed: '.$logError->getMessage().')');
        }
    }

    /**
     *==========================================================
     * Get Access Token Function
     *==========================================================
     * This function served as the utility for retrieving info or
     * data from the specific url and return the response from that url
     * @return response data
     */
    /**
     * OAuth token path (must come from config — env() is empty when config is cached).
     */
    protected function authTokenPath(): string
    {
        $path = trim((string) config('odds_api.auth_token_uri', 'oauth/token'));

        if ($path === '') {
            Log::warning('SportsData API: auth_token_uri empty in config; using oauth/token.');

            return 'oauth/token';
        }

        return ltrim($path, '/');
    }

    protected function apiHostBase(?ApiDetails $api_details): ?string
    {
        if (! $api_details || empty($api_details->hostname)) {
            Log::error('SportsData API: sd_api_details row missing or hostname empty.');

            return null;
        }

        $hostname = trim((string) $api_details->hostname);
        $hostname = preg_replace('#^https?://#i', '', $hostname);

        return 'http://' . rtrim($hostname, '/') . '/';
    }

    public function get_access_token()
    {
        $api_details = ApiDetails::find(1);
        $host = $this->apiHostBase($api_details);
        if ($host === null) {
            return null;
        }

        $tokenUrl = $host . $this->authTokenPath();
        if (! str_contains($tokenUrl, 'oauth')) {
            Log::error('SportsData API: invalid token URL (check AUTH_TOKEN_URI / config:cache).', [
                'url' => $tokenUrl,
            ]);

            return null;
        }

        $get_token_response = null;
        $params['headers']     = array('headers' => array(
                            'Accept'     => 'application/json',)
                        );
        $params['form_params'] = array(
                                    'username'=> $api_details->username, 
                                    'password' => $api_details->password,
                                    'grant_type' => $api_details->grant_type,
                                    'client_id' => $api_details->client_id,
                                    'client_secret' => $api_details->client_secret
                                );

        $params_refresh_token['form_params'] = array(
                            'grant_type' => 'refresh_token',
                            'client_id' => $api_details->client_id,
                            'client_secret' => $api_details->client_secret,
                            'refresh_token' => $api_details->refresh_token
                        );

        if(is_null($api_details->access_token) OR is_null($api_details->refresh_token)):
            for ($i=0; $i < 4; $i++):
                $get_token = $this->post_request($tokenUrl, $params);
                if(!$get_token):
                    continue;
                endif;
                if($get_token->getStatusCode() == 200):
                    $get_token_response = json_decode($get_token->getBody());
                    $get_token_response->host = $host;
                    $get_token_response->status_code = 200;
                    $api_details->access_token = $get_token_response->access_token;
                    $api_details->refresh_token = $get_token_response->refresh_token;
                    $api_details->token_type = $get_token_response->token_type;
                    $api_details->token_expires_in = date('Y-m-d H:i:s', time()+$get_token_response->expires_in);
                    $api_details->save();
                    break;
                endif;
            endfor;
        else:
            if(date('Y-m-d H:i:s', strtotime($api_details->token_expires_in)) > date('Y-m-d H:i:s')):
                $get_token_response = $api_details;
                $get_token_response->host = $host;
                $get_token_response->status_code = 200;
            else:
                for ($i=0; $i < 4; $i++):
                    $get_token = $this->post_request($tokenUrl, $params_refresh_token);

                    if(!$get_token):
                        for ($i=0; $i < 4; $i++):
                            $get_token = $this->post_request($tokenUrl, $params);
                            if(!$get_token):
                                continue;
                            else:
                                if($get_token->getStatusCode() == 200):
                                    $get_token_response = json_decode($get_token->getBody());
                                    $get_token_response->host = $host;
                                    $get_token_response->status_code = 200;
                                    $api_details->access_token = $get_token_response->access_token;
                                    $api_details->refresh_token = $get_token_response->refresh_token;
                                    $api_details->token_type = $get_token_response->token_type;
                                    $api_details->token_expires_in = date('Y-m-d H:i:s', time()+$get_token_response->expires_in);
                                    $api_details->save();
                                    break;
                                endif;
                            endif;
                        endfor;
                    else:
                        if($get_token->getStatusCode() == 200):
                            $get_token_response = json_decode($get_token->getBody());
                            $get_token_response->host = $host;
                            $get_token_response->status_code = 200;
                            $api_details->access_token = $get_token_response->access_token;
                            $api_details->refresh_token = $get_token_response->refresh_token;
                            $api_details->token_type = $get_token_response->token_type;
                            $api_details->token_expires_in = date('Y-m-d H:i:s', time()+$get_token_response->expires_in);
                            $api_details->save();
                            break;
                        endif;
                    endif;
                endfor;
            endif;
        endif;

        return $get_token_response;
    }
}
