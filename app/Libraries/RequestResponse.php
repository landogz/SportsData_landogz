<?php
/**
 * RequestResponse Library
 *
 * @author ADT
 */

namespace App\Libraries;

use App\Models\ApiDetails;

/**
 * @property \GuzzleHttp\Client $client
 */
class RequestResponse
{
    public function __construct()
    {
        set_time_limit(0);
        $this->client = new \GuzzleHttp\Client();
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
            return false;
        }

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
            return false;
        }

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
        $authTokenUri = (string) config('odds_api.auth_token_uri');
        if ($authTokenUri === '') {
            throw new \RuntimeException(
                'odds_api.auth_token_uri is empty. Set AUTH_TOKEN_URI in .env and run: php artisan config:clear (or config:cache after setting .env).'
            );
        }

        $api_details = ApiDetails::find(1);
        $host = 'http://'.$api_details->hostname.'/';
        $authUrl = $host.$authTokenUri;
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
                $get_token = $this->post_request($authUrl, $params);
                if($i > 4):
                    $get_token_response = json_decode($get_token->getBody());
                    $get_token_response->status_code = $get_token->getStatusCode();
                    break;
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
                    $get_token = $this->post_request($authUrl, $params_refresh_token);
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

        if ($get_token_response === null) {
            throw new \RuntimeException('OAuth token could not be obtained. Check api_details, auth URL: '.$authUrl.' , and credentials.');
        }

        return $get_token_response;
    }
}
