<?php

namespace App\Http\Repositories\Base;

use App\FileStorage;
use App\PrimeXDrive;
use App\Models\BarangayContent;
use Illuminate\Http\UploadedFile;

class BarangayContentRepository
{
    use FileStorage, PrimeXDrive;
    public function update($request)
    {
        $barangayProfileId = tenant('id'); // assuming you use this for multi-tenancy

        $barangayContent = BarangayContent::where('barangay_profile_id', $barangayProfileId)->first();

        $notice_boards = $request['notice_boards'] ?? [];

        $tourists_spots = $request['tourists_spots'] ?? [];

        $news = $request['news'] ?? [];

        $facilities = $request['facilities'] ?? [];

        foreach ($notice_boards as $key => $board) {
            $currentDocument = $barangayContent->notice_boards[$key]['document'] ?? null;

            // Document
            if (isset($board['document']) && $board['document'] instanceof UploadedFile) {
                $notice_boards[$key]['document'] = $this->updateFileAndPhoto(
                    $request,
                    $currentDocument,
                    'notice-boards/document',
                    "notice_boards.{$key}.document"
                );

                $this->uploadPDriveFile([
                    'folder' => 'notice-boards',
                    'path' => $notice_boards[$key]['document'],
                    'name' => $board['title'] . '-' . now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, "notice_boards.{$key}.document"),
                    'current_path' => $currentDocument,
                    'mime_type' => $request->file("notice_boards.{$key}.document")->getMimeType(),
                ]);
            } else {
                // Keep string path or null
                $notice_boards[$key]['document'] = $currentDocument;
            }

            // Additional Details
            if (isset($board['additional_details']) && is_array($board['additional_details'])) {
                foreach ($board['additional_details'] as $detailKey => $detail) {
                    if (isset($detail['document']) && $detail['document'] instanceof UploadedFile) {
                        $notice_boards[$key]['additional_details'][$detailKey]['document'] = $this->updateFileAndPhoto(
                            $request,
                            $detail['document'],
                            'notice-boards/additional-details/document',
                            "notice_boards.{$key}.additional_details.{$detailKey}.document"
                        );

                        $this->uploadPDriveFile([
                            'folder' => 'notice-boards/additional-details',
                            'path' => $notice_boards[$key]['additional_details'][$detailKey]['document'],
                            'name' => $barangayContent->bidStages[$detail['stage']] . '-' . now()->format('Y-m-d_H-i-s'),
                            'size' => getFileSizeInMB($request, "notice_boards.{$key}.additional_details.{$detailKey}.document"),
                            'current_path' => null, // Assuming no previous path for additional details
                            'mime_type' => $request->file("notice_boards.{$key}.additional_details.{$detailKey}.document")->getMimeType(),
                        ]);
                    } else {
                        // Keep string path or null
                        $notice_boards[$key]['additional_details'][$detailKey]['document'] = null;
                    }
                }
            }
        }


        foreach ($tourists_spots as $key => $spot) {

            $currentPhoto = $barangayContent->tourists_spots[$key]['image'] ?? null;

            if (isset($spot['image']) && $spot['image'] instanceof UploadedFile) {

                $tourists_spots[$key]['image'] = $this->updateFileAndPhoto(
                    $request,
                    $currentPhoto,
                    'tourists-spots/photo',
                    "tourists_spots.{$key}.image"
                );

                $this->uploadPDriveFile([
                    'folder' => 'tourists-spots',
                    'path' => $tourists_spots[$key]['image'],
                    'name' => $spot['name'] . '-' . now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, "tourists_spots.{$key}.image"),
                    'current_path' => $currentPhoto,
                    'mime_type' => $request->file("tourists_spots.{$key}.image")->getMimeType(),
                ]);
            } else {
                $tourists_spots[$key]['image'] = $currentPhoto;
            }
        }

        foreach ($news as $key => $newItem) {

            $currentPhoto = $barangayContent->news[$key]['photo'] ?? null;

            if (isset($newItem['photo']) && $newItem['photo'] instanceof UploadedFile) {

                $news[$key]['photo'] = $this->updateFileAndPhoto(
                    $request,
                    $currentPhoto,
                    'news/photo',
                    "news.{$key}.photo"
                );

                $this->uploadPDriveFile([
                    'folder' => 'news',
                    'path' => $news[$key]['photo'],
                    'name' => $newItem['title'] . '-' . now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, "news.{$key}.photo"),
                    'current_path' => $currentPhoto,
                    'mime_type' => $request->file("news.{$key}.photo")->getMimeType(),
                ]);
            } else {
                $news[$key]['photo'] = $currentPhoto;
            }
        }

        foreach ($facilities as $key => $facility) {
            $photos = $facility['photos'] ?? [];

            if (empty($photos)) {
                $facilities[$key]['photos'] = $barangayContent->facilities[$key]['photos'] ?? [];
            } else {
                foreach ($photos as $photoKey => $photo) {
                    $currentPhoto = $barangayContent->facilities[$key]['photos'][$photoKey] ?? null;

                    if (isset($photo) && $photo instanceof UploadedFile) {
                        $facilities[$key]['photos'][$photoKey] = $this->updateFileAndPhoto(
                            $request,
                            $currentPhoto,
                            'facilities/photo',
                            "facilities.{$key}.photos.{$photoKey}"
                        );

                        $this->uploadPDriveFile([
                            'folder' => 'facilities',
                            'path' => $facilities[$key]['photos'][$photoKey],
                            'name' => $facility['name'] . '-' . now()->format('Y-m-d_H-i-s'),
                            'size' => getFileSizeInMB($request, "facilities.{$key}.photos.{$photoKey}"),
                            'current_path' => $currentPhoto,
                            'mime_type' => $request->file("facilities.{$key}.photos.{$photoKey}")->getMimeType(),
                        ]);
                    } else {
                        // Keep string path or null
                        $facilities[$key]['photos'][$photoKey] = $currentPhoto;
                    }
                }
            }
        }

        $barangayContent = BarangayContent::updateOrCreate(
            ['barangay_profile_id' => $barangayProfileId],
            [
                'content' => $request['contents'] ?? ($barangayContent->content ?? null),
                'introduction' => $request['introduction'] ?? ($barangayContent->introduction ?? null),
                'chairman_message' => $request['chairman_message'] ?? ($barangayContent->chairman_message ?? null),
                'history_heritage' => $request['history_heritage'] ?? ($barangayContent->history_heritage ?? null),
                'quick_facts' => $request['quick_facts'] ?? ($barangayContent->quick_facts ?? null),
                'notice_boards' => $notice_boards ?: ($barangayContent->notice_boards ?? null),
                'trivias' => $request['trivias'] ?? ($barangayContent->trivias ?? null),
                'tourists_spots' => $tourists_spots ?: ($barangayContent->tourists_spots ?? null),
                'news' => $news ?: ($barangayContent->news ?? null),
                'socials' => $request['socials'] ?? ($barangayContent->socials ?? null),
                'adjacent_locations' => $request['adjacent_locations'] ?? ($barangayContent->adjacent_locations ?? null),
                'location_and_physical_features' => $request['location_and_physical_features'] ?? ($barangayContent->location_and_physical_features ?? null),
                'facilities' => $facilities ?: ($barangayContent->facilities ?? null),
                'created_by' => $barangayContent->created_by ?? auth()->id(),
                'updated_by' => auth()->id(),
            ]
        );

        return response()->json([
            'message' => 'Content updated successfully.',
        ]);
    }
}
