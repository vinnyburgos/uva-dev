<?php
    die;
require __DIR__ . '/vendor/autoload.php';

use FacebookAds\Api;
use FacebookAds\Logger\CurlLogger;
use FacebookAds\Object\ServerSide\ActionSource;
use FacebookAds\Object\ServerSide\Content;
use FacebookAds\Object\ServerSide\CustomData;
use FacebookAds\Object\ServerSide\DeliveryCategory;
use FacebookAds\Object\ServerSide\Event;
use FacebookAds\Object\ServerSide\EventRequest;
use FacebookAds\Object\ServerSide\UserData;


$access_token = 'EAAielGZBMhukBALqhD1gNRDZAorKxZCistJZA33BKYTamnhaxZB20QKiNlapLE4pw4V1MZBw5FTgJNYPnnMxtiNN3dfK5JjzlEBrhDSQoD7VYx9PyMCWVFwCCn6ZANobcU3ZCTkdRW3JmxD35Q7FQ9ZAh2bW7bcFnXlvQYhcxDQ2WS0ZCx9l4ereZCS';
$pixel_id = '442646905918033';
$ipAddress = '';
if(isset($_SERVER["HTTP_CF_CONNECTING_IP"])){
    $ipAddress = $_SERVER["HTTP_CF_CONNECTING_IP"];
} else{
    $ipAddress = $_SERVER['REMOTE_ADDR'];
}

$api = Api::init(null, null, $access_token);
$api->setLogger(new CurlLogger());

$user_data = (new UserData())
    ->setClientIpAddress($ipAddress)
    ->setClientUserAgent($_SERVER['HTTP_USER_AGENT']);


$event = (new Event())
    ->setEventName($_POST["event_name"])
    ->setEventTime(time())
    ->setEventSourceUrl($_SERVER["HTTP_REFERER"])
    ->setUserData($user_data);

$events = array();
array_push($events, $event);

$request = (new EventRequest($pixel_id))
    ->setEvents($events);
$response = $request->execute();

?>