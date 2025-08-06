<?php

namespace App\Helper;

use App\Models\EventRating;
use App\Models\UserRating;
use Illuminate\Support\Str;

class Helper
{
    // Upload Image
    public static function fileUpload($file, $folder, $name)
    {
        $imageName = Str::slug($name) . '.' . $file->extension();
        $file->move(public_path('uploads/' . $folder), $imageName);
        $path = 'uploads/' . $folder . '/' . $imageName;
        return $path;
    }

    /**
     *
     * Get Fcs Token
     * @return string
     */
    public static function getFcsToken()
    {
        $credentialsFilePath = base_path('firebase/kam_service_account.json');
        $client = new \Google_Client();
        $client->setAuthConfig($credentialsFilePath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $apiurl = 'https://fcm.googleapis.com/v1/projects/restaurant-reservation-a-9c1c6/messages:send';
        $client->refreshTokenWithAssertion();
        $token = $client->getAccessToken();

        return $token['access_token'];
    }


    /**
     * Send Notification on movile
     * @param mixed
     * @return void
     */
    public function sendNotifyMobile($data){
        $fcm = self::getFcsToken();
        $headers = [
            "Authorization: Bearer $fcm",
            'Content-Type: application/json',
        ];
    }


    /**
     *
     * Get Fcs Token
     * @return string
     */
    public static function GetRating($modal, $id)
    {
        if($modal == 'event'){
            $eventRating = EventRating::where('event_id', $id)->get()->avg('rating');
            return $eventRating;

        }elseif($modal == 'user'){
            $userRating = UserRating::where('user_id', $id)->get()->average('rating');
            return $userRating;
        }
    }
}
