<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Log;
//use Illuminate\Support\Facades\Auth;
use App\Events\ImageChanged;
use App\Domain\Image\ImageService;
use App\Domain\User\UserService;
use App\Domain\Imprint\ImprintService;
use App\Http\Requests\StorePrintRequest;

class PrintsController extends Controller
{
    public function __construct(
        protected ImageService $ImageService,
        protected ImprintService $ImprintService,
        protected UserService $userService
    ) {
    }


    public function getExpNumber(Request $request)
    {
        $uid = $this->uid();
        $exp_number = $this->ImprintService->getNextPrintId($uid);
        return json_encode([
            'exp_number' => $exp_number
        ]);
    }

    public function getQuota(Request $request)
    {
        $uid = $this->uid();
        $data = $this->userService->getCurrectUser($uid);
        $size = number_format($data['used'] / (1024 * 1024), 2);

        return json_encode([
            'used' => $size,
            'quota' => $data['quota'],

        ]);
    }

    public function save(StorePrintRequest $request)
    {
        $uid = $this->uid();
        $all = $request->all();
        $data = $this->userService->getCurrectUser($uid);


        if ($all['photo'] != null) {
            $imageToDelete = null;

            if ($this->ImageService->isBase64Data($all['photo'])) {
                if ($all['id']) {
                    $item = $this->ImprintService->getUserPrint($uid, $all['id'])->toArray();
                    $imageToDelete = $item['photo'];
                }

            }

            if (
                $this->ImageService->validateQuotaAction(
                    strlen(string: $all['photo']),
                    $this->ImageService->getFileSize($imageToDelete),
                    $data['used'],
                    $data['quota'] * 1024 * 1024
                )
            ) {
                $all['photo'] = $this->ImageService->deployRemoveImage($uid, $all['photo'], $imageToDelete);
            } else {
                return json_encode([
                    'error' => 'Disc quota reached',
                ]);
            }

        }
       

        $this->ImprintService->save($uid, $all);

        return json_encode([
            'result' => 'ok',
        ]);

    }

    public function delete(Request $request)
    {
        $uid = $this->uid();
        $all = $request->all();
        if ($uid > 0) {
            $imprint = $this->ImprintService->getUserPrint($uid, $all['id']);
            //  $itemArray=$item->toArray();
            if ($imprint->getPhoto() != null) {
                event(new ImageChanged(null, null, $imprint->getPhoto()));
            }
            $this->ImprintService->delete($imprint);
        }
    }

    public function getAll(Request $request)
    {
       
        $uid = $this->uid();
      
        $imprints = $this->ImprintService->getUserPrintsWithTasks($uid);
       
        $imprints = array_map(function ($item) {
            if ($item['photo'] != null) {
                $item['photo'] = asset('storage/images/' . $item['photo']);
            }
            $item['date'] = \Carbon\Carbon::parse($item['date'])->format('Y-m-d');
            return $item;
        }, $imprints);
        return json_encode($imprints);
    }

    public function import(Request $request)
    {
        $uid = $this->uid();
        $all = $request->all();

        if ($uid > 0) {
            $data = $this->userService->getCurrectUser($uid);
            $input = [];
            foreach ($all['items'] as $item) {
                $input[$item['id']] = $item;
            }
           
            $prints = $this->ImprintService->getUserPrints($uid);
            foreach ($prints as $print) {
                $printArray[$print->getId()] = $print;
            }
            $imported = 0;
            $updated = 0;
            $importedSize = $data['used'];
            $skipped = 0;
            $skippedQuota = 0;

            $ids = array_keys($input);
            foreach ($ids as $id) {
                $photoSize = strlen($input[$id]['photo']);
                if (
                    $this->ImageService->validateQuotaAction(
                        strlen($input[$id]['photo']),
                        0,
                        $importedSize,
                        $data['quota'] * 1024 * 1024
                    ) == false
                ) {
                    $skippedQuota++;
                } else if (isset($printArray[$id])) {
                    $inputMTime = strtotime($input[$id]['date']);
                    $printMTime = strtotime($printArray[$id]->getDate());
                    if ($inputMTime < $printMTime) {
                        //skip
                        $skipped++;
                        continue;
                    } elseif ($inputMTime > $printMTime) {
                        //update
                        $updated++;
                        $input[$id]['photo'] = $this->ImageService->deployRemoveImage($uid, $input[$id]['photo'], null);
                        $this->ImprintService->save($uid, $input[$id]);
                        $importedSize += $photoSize;
                    } else {
                        $skipped++;
                    }
                } else {
                    //insert
                    $input[$id]['photo'] = $this->ImageService->deployRemoveImage($uid, $input[$id]['photo'], null);
                    $this->ImprintService->save($uid, $input[$id]);
                    $imported++;
                    $importedSize += $photoSize;
                }
            }
            return json_encode([
                'imported' => $imported,
                'updated' => $updated,
                'size' => $importedSize,
                'skipped' => $skipped,
                'skippedQuota' => $skippedQuota,
                'total' => count($ids)
            ]);
        }
    }

    public function deleteAll(Request $request)
    {
        $uid = $this->uid();
        if ($uid > 0) {
            $this->ImprintService->deleteAll($uid);
            $excessImages = $this->ImageService->getUserImages($uid, true);
            foreach ($excessImages as $file) {
                $this->ImageService->delete($file);
            }
            return json_encode(['result' => 'ok']);
        }
    }
}