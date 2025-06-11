<?php

namespace App\Http\Controllers;

use App\Models\Connection;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Notifications\ConnectionRequestNotification;
use Illuminate\Support\Facades\Validator;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Notifications\ConnectionDisconnected;
use App\Notifications\ConnectionRequestAccepted;
use App\Notifications\ConnectionRequestRejected;

class ConnectionController extends BaseController
{

    public function sendRequest(Request $request, User $receiver)
    {
        $sender = auth()->user();

        if ($sender->id === $receiver->id) {
            return $this->sendError('Cannot connect with yourself',[],422);
        }

        $exists = Connection::where(function ($q) use ($sender, $receiver) {
            $q->where('sender_id', $sender->id)
              ->where('receiver_id', $receiver->id);
        })->orWhere(function ($q) use ($sender, $receiver) {
            $q->where('sender_id', $receiver->id)
              ->where('receiver_id', $sender->id);
        })->first();

        if ($exists && $exists->status != 'rejected') {
            return $this->sendError('Connection request already exists or you are already connected',[],409);
        }

        if($exists && $exists->status == 'rejected'){
            $exists->status = 'pending';
            $exists->sender_id = $sender->id;
            $exists->receiver_id = $receiver->id;
            $exists->save();
        }
        else{
            Connection::create([
                'sender_id' => $sender->id,
                'receiver_id' => $receiver->id,
            ]);
        }

        $receiver->notify(new ConnectionRequestNotification($sender));

        return $this->sendResponse([], 'Connection request sent.');
    }


    public function acceptRequest($connectionId)
    {
        $connection = Connection::findOrFail($connectionId);

        if ($connection->receiver_id !== auth()->id()) {
            return $this->sendError('Unauthorized',[],403);
        }

        if($connection->status == 'accepted')
        {
            return $this->sendError('You are already connected',[],400);

        }

        $connection->update(['status' => 'accepted']);

        $connection->sender->notify(new ConnectionRequestAccepted($connection->receiver));

        return $this->sendResponse([], 'Connection accepted.');
    }

    public function cancelRequest($connectionId)
    {
        $connection = Connection::findOrFail($connectionId);

        if ($connection->status !== 'pending') {
            return $this->sendError('Only pending requests can be cancelled.', [], 422);
        }

        if ($connection->sender_id !== auth()->id()) {
            return $this->sendError('Unauthorized. Only the sender can cancel the request.', [], 403);
        }

        $connection->delete();

        return $this->sendResponse([], 'Connection request cancelled successfully.');
    }


    public function rejectRequest($connectionId)
    {
        $connection = Connection::findOrFail($connectionId);

        if ($connection->receiver_id !== auth()->id()) {
            return $this->sendError('Unauthorized',[],403);
        }


        if($connection->status == 'rejected')
        {
            return $this->sendError('You are already rejected',[],400);
        }

        $connection->update(['status' => 'rejected']);

        $connection->sender->notify(new ConnectionRequestRejected($connection->receiver));

        return $this->sendResponse([], 'Connection rejected.');
    }


    public function myConnections()
    {

        $userId = auth()->id();

        $connections = Connection::where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)
                  ->orWhere('receiver_id', $userId);
            })
            ->where('status', 'accepted')
            ->with(['sender:id,name,email,image', 'receiver:id,name,email,image'])
            ->get();

        $connectedUsers = $connections->map(function ($connection) use ($userId) {
            $connectedUser = $connection->sender_id === $userId
                ? $connection->receiver
                : $connection->sender;

            return [
                'connection_id' => $connection->id,
                'user' => [
                    'id' => $connectedUser->id,
                    'name' => $connectedUser->name,
                    'email' => $connectedUser->email,
                    'image' => $connectedUser->image
                ],
            ];
        });

        return $this->sendResponse($connectedUsers, 'Connection List');

    }


    public function connectionRequests()
    {
        $userId = auth()->id();

        $requests = Connection::where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)
                ->orWhere('receiver_id', $userId);
            })
            ->where('status', 'pending')
            ->with(['sender', 'receiver'])
            ->get();

        return $this->sendResponse($requests, 'Connection Requested And Recieved List');
    }


    public function removeConnection($connectionId)
    {
        $connection = Connection::findOrFail($connectionId);

        if ($connection->sender_id !== auth()->id() && $connection->receiver_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $loggedInUser = auth()->user();

        $userToBeNotified = ($connection->sender_id == $loggedInUser->id) ? $connection->receiver : $connection->sender ;

        $connection->delete();

        $userToBeNotified->notify(new ConnectionDisconnected($loggedInUser,$userToBeNotified));

        return $this->sendResponse([], 'Connection disconnected.');
    }



}

