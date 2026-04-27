<?php
/**
 * RequestResponse Library
 *
 * @author ADT
 */

namespace App\Libraries;

use GuzzleHttp\Client;
// use Goutte\Client as CrawlerClient;

use App\Models\ApiDetails;
class RequestResponse 
{
    public function __construct()
    {
        set_time_limit(0);
        $this->client = new \GuzzleHttp\Client();
    }

    /**
     * OAuth POST URL. Uses config (not env()) so it works with `config:cache`.
     */
    protected function authTokenUrl(string $baseWithTrailingSlash): string
    {
        $path = (string) config('sportsdata.auth_token_uri', 'oauth/token');
        $path = trim($path, '/');
        if ($path === '') {
            throw new \RuntimeException('AUTH_TOKEN_URI is empty. Set AUTH_TOKEN_URI in .env (e.g. oauth/token), then run: php artisan config:clear && php artisan config:cache on the server.');
        }

        return rtrim($baseWithTrailingSlash, '/').'/'.$path;
    }

    private static function logRequestFailure(string $url, \Throwable $e): void
    {
        error_log('RequestResponse: '.$e->getMessage().' (URL: '.$url.')');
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

        } catch(\Throwable $e) {
            self::logRequestFailure($url, $e);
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

        } catch(\Throwable $e) {
            self::logRequestFailure($url, $e);
            return false;
        }
        
        // Return response if we've connected
        return $response;
    }

    /**
     *==========================================================
     * Get Access Token Function
     *==========================================================
     * This function served as the utility for retrieving info or
     * data from the specific url and return the response from that url
     * @return response data
     */
    public function get_access_token()
    {
        $get_token_response = null;
        $api_details = ApiDetails::find(1);
        if ($api_details === null) {
            throw new \RuntimeException('api_details row (id=1) is missing. Configure the OAuth client in the database.');
        }
        $host = 'http://'.$api_details->hostname.'/';
        $authUrl = $this->authTokenUrl($host);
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
        $params_refresh_merged = $params;
        $params_refresh_merged['form_params'] = $params_refresh_token['form_params'];

        if(is_null($api_details->access_token) OR is_null($api_details->refresh_token)):
            for ($i=0; $i < 4; $i++):
                $get_token = $this->post_request($authUrl, $params);
                if($i > 4):
                    $get_token_response = json_decode($get_token->getBody());
                    $get_token_response->status_code = $get_token->getStatusCode();
                    break;
                endif;
                if($get_token && $get_token->getStatusCode() == 200):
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
                    $get_token = $this->post_request($authUrl, $params_refresh_merged);
                    if($i > 4):
                        $get_token_response = json_decode($get_token->getBody());
                        $get_token_response->status_code = $get_token->getStatusCode();
                        break;
                    endif;

                    if(!$get_token):
                        for ($i=0; $i < 4; $i++):
                            $get_token = $this->post_request($authUrl, $params);
                            if($i > 4):
                                $get_token_response = json_decode($get_token->getBody());
                                $get_token_response->status_code = $get_token->getStatusCode();
                                break;
                            endif;
                            if(!$get_token):
                                continue;
                            else:
                                if($get_token && $get_token->getStatusCode() == 200):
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
                        if($get_token && $get_token->getStatusCode() == 200):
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

        if ($get_token_response === null) {
            throw new \RuntimeException('OAuth token could not be obtained. Check api_details hostname, sportsdata.auth_token_uri (AUTH_TOKEN_URI in .env), `php artisan config:cache`, and that POST '.$authUrl.' returns HTTP 200.');
        }

        return $get_token_response;
    }

    /**
     * Normalize JSON from GET_SPORT_SCORE: always an object with `data` as a list of games.
     * Top-level JSON arrays and missing `data` were leaving the scores table empty.
     */
    public function decodeSportsScoresBody(string $body): \stdClass
    {
        $decoded = json_decode($body);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return (object) ['data' => []];
        }
        if (is_array($decoded)) {
            return (object) ['data' => $decoded];
        }
        if (!is_object($decoded)) {
            return (object) ['data' => []];
        }
        if (!property_exists($decoded, 'data') || $decoded->data === null) {
            $decoded->data = [];
        } elseif (is_object($decoded->data)) {
            $decoded->data = [$decoded->data];
        } elseif (!is_array($decoded->data)) {
            $decoded->data = [];
        }

        return $decoded;
    }
}
