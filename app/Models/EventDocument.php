<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use App\Helpers\Helper;



class EventDocument extends Model
{
    use HasFactory;

    protected $table = 'event_documents';
    protected $fillable = [
        'event_id', 
        'file',
        'user_visible',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
    ];

    function documentCount($eventId=0)
    {
        return self::where('event_id', $eventId)->count();    
    }

    public function getEventDocuments($eventId=0){
        return self::select('id','file','user_visible')->where('event_id',$eventId)->get()->toArray();
    }

    public function removeEventDocuments($eventDocumentId=0)
    {
        $uploadFolderPath       = config('constants.files.event_documents');
        $filePath               = public_path($uploadFolderPath);
        $deleted                = false;
        
        $fileName = ''; $deleted = 0;
        $eventDocument = self::where(['id' => $eventDocumentId])->first();
        if(!empty($eventDocument)){
            $fileName = Arr::get($eventDocument,'file');

           $deleted = $eventDocument->delete();
        }

        if($deleted)
        {

            $fileNameWithPath = $filePath.'/'.$fileName;
            Helper::removeFile($fileNameWithPath);

            $thumbnailWithPath = $filePath.'/thumbnail/'.$fileName;
            Helper::removeFile($thumbnailWithPath);

        }

        return $deleted;
    }

    public function updateUserVisibleFlag($eventDocumentId, $visibilityFlag)
    {
        $eventDocument = EventDocument::findOrFail($eventDocumentId);
        $eventDocument->update(['user_visible' => $visibilityFlag]);
    }
}
    
