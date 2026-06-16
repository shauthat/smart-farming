<?php

namespace App\Http\Controllers\WebControllers;

use App\Http\Controllers\Controller;
use App\Models\NodeSendLog;
use App\Http\Requests\StoreNodeSendLogRequest;
use App\Http\Requests\UpdateNodeSendLogRequest;
use App\Models\Node;

class NodeSendLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nodes = Node::withcount(['nodeSendLogs'])
            ->with(['latestNodeSendLog'])
            ->withAvg('nodeSendLogs', 'delay')
            ->withAvg('nodeSendLogs', 'jitter')
            ->get();

        $nodeSendLogs = NodeSendLog::with([
            'node',
            'airTemperature',
            'humidity',
            'soilMoistures' => ['plant']
        ])->orderBy('created_at', 'desc')
            ->paginate(100);

        return view('node-send-logs.index', [
            'title' => 'Smart Farming | Log Pengiriman',
            'nodes' => $nodes,
            'nodeSendLogs' => $nodeSendLogs,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNodeSendLogRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(NodeSendLog $nodeSendLog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NodeSendLog $nodeSendLog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNodeSendLogRequest $request, NodeSendLog $nodeSendLog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NodeSendLog $nodeSendLog)
    {
        //
    }
}
