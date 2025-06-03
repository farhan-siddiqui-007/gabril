<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\API\BaseController as BaseController;


class NotificationsApiController extends BaseController
{
    public function index(Request $request)
    {
        $notifications = auth()->user()->notifications()->latest()->get();

        return $this->sendResponse($notifications, 'notifications list.');
    }

    public function markAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return $this->sendResponse([], 'All notifications marked as read.');

    }

    public function markSingle($id)
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();

        if (!$notification) {
            return $this->sendError('Notification not found',[],404);
        }

        $notification->markAsRead();

        return $this->sendResponse([], 'Notification marked as read.');

    }

    public function destroy($id)
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();

        if (!$notification) {
            return $this->sendError('Notification not found',[],404);
        }

        $notification->delete();
        return $this->sendResponse([], 'Notification deleted.');
    }
}
