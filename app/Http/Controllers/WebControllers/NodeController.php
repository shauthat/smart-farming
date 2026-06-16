<?php

namespace App\Http\Controllers\WebControllers;

use App\Http\Controllers\Controller;
use App\Models\Node;
use App\Http\Requests\StoreNodeRequest;
use App\Http\Requests\UpdateNodeRequest;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class NodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Node::class);

        $nodes = Node::get();

        return view('nodes.index', [
            'title' => 'Smart Farming | Node',
            'nodes' => $nodes,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Node::class);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNodeRequest $request)
    {
        try {
            $node = new Node();
            $node->name = $request->nama;
            $node->connected_sensor = $request->sensor;
            $node->save();

            return response()->json([
                'title' => 'Berhasil',
                'status' => 'success',
                'message' => 'Data Berhasil Ditambah.',
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'title' => 'Error!',
                'status' => 'error',
                'message' => 'Terjadi kesalahan database.'
            ], 500);
        } catch (HttpException $e) {
            return response()->json([
                'title' => 'Error!',
                'status' => 'error',
                'message' => $e->getMessage()
            ], $e->getStatusCode());
        } catch (HttpResponseException $e) {
            return response()->json([
                'title' => 'Error!',
                'status' => 'error',
                'message' => 'Terjadi kesalahan dalam respons.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'title' => 'Error!',
                'status' => 'error',
                'message' => 'Terjadi kesalahan server.'
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Node $node)
    {
        $this->authorize('view', $node);

        $node->load([
            'plants',
            'oldestNodeSendLog',
            'latestNodeSendLog'
        ])->loadCount('nodeSendLogs')
            ->loadAvg('nodeSendLogs', 'delay')
            ->loadAvg('nodeSendLogs', 'jitter');

        $nodeSendLogs = $node->nodeSendLogs()->with([
            'node',
            'airTemperature',
            'humidity',
            'soilMoistures' => ['plant']
        ])->orderBy('created_at', 'desc')
            ->paginate(100);


        $expectedStart = 1; // data_send_count paket pertama node

        $data = $node->nodeSendLogs()
            ->selectRaw('
        FROM_UNIXTIME(FLOOR(UNIX_TIMESTAMP(created_at)/1800)*1800) AS interval_start,
        AVG(delay) AS average_delay,
        AVG(jitter) AS average_jitter,
        MIN(data_send_count) AS min_count,
        MAX(data_send_count) AS max_count,
        COUNT(*) AS log_count
    ')
            ->groupBy('interval_start')
            ->orderBy('interval_start', 'asc')
            ->get();


        $previousMax = null;
        $data = $data->map(function ($row) use (&$previousMax, $expectedStart) {
            $expectedCount = ($row->max_count - $row->min_count) + 1;

            if (is_null($previousMax)) {
                $gapStart = $row->min_count - $expectedStart;
                if ($gapStart > 0) {
                    $expectedCount += $gapStart;
                }
            } else {
                $gapBetween = $row->min_count - $previousMax - 1;
                if ($gapBetween > 0) {
                    $expectedCount += $gapBetween;
                }
            }

            // Simpan hasil final
            $row->data_send_count = $expectedCount;

            // Update previousMax untuk interval berikutnya
            $previousMax = $row->max_count;

            return $row;
        });


        $dataSendChartData = [];
        $delayChartData = [];
        $jitterChartData = [];

        foreach ($data as $record) {
            $xLabel = $record->interval_start;

            $dataSendChartData[] = [
                'x' => $xLabel,
                'y' => $record->data_send_count,
            ];
            $delayChartData[] = [
                'x' => $xLabel,
                'y' => $record->average_delay,
            ];
            $jitterChartData[] = [
                'x' => $xLabel,
                'y' => $record->average_jitter,
            ];
        }


        return view('nodes.show', [
            'title' => 'Smart Farming | Node - ' . $node->name,
            'node' => $node,
            'nodeSendLogs' => $nodeSendLogs,
            'dataSendChartData' => json_encode($dataSendChartData),
            'delayChartData' => json_encode($delayChartData),
            'jitterChartData' => json_encode($jitterChartData),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Node $node)
    {
        $this->authorize('update', $node);

        try {
            return response()->json(
                [
                    'nama' => $node->name,
                    'sensor' => $node->connected_sensor,
                ]
            );
        } catch (Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan saat mengambil data.'], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNodeRequest $request, Node $node)
    {
        try {
            $node->name = $request->nama;
            $node->connected_sensor = $request->sensor;
            $node->save();

            return response()->json([
                'title' => 'Berhasil',
                'status' => 'success',
                'message' => 'Data Berhasil Diupdate.',
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'title' => 'Error!',
                'status' => 'error',
                'message' => 'Terjadi kesalahan database.'
            ], 500);
        } catch (HttpException $e) {
            return response()->json([
                'title' => 'Error!',
                'status' => 'error',
                'message' => $e->getMessage()
            ], $e->getStatusCode());
        } catch (HttpResponseException $e) {
            return response()->json([
                'title' => 'Error!',
                'status' => 'error',
                'message' => 'Terjadi kesalahan dalam respons.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'title' => 'Error!',
                'status' => 'error',
                'message' => 'Terjadi kesalahan server.'
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Node $node)
    {
        $this->authorize('delete', $node);

        try {
            $node->nodeSendLogs()->delete();
            $node->delete();

            return response()->json([
                'title' => 'Deleted!',
                'status' => 'success',
                'message' => 'Berhasil Dihapus.',
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'title' => 'Error!',
                'status' => 'error',
                'message' => 'Terjadi kesalahan database.'
            ], 500);
        } catch (HttpException $e) {
            return response()->json([
                'title' => 'Error!',
                'status' => 'error',
                'message' => $e->getMessage()
            ], $e->getStatusCode());
        } catch (HttpResponseException $e) {
            return response()->json([
                'title' => 'Error!',
                'status' => 'error',
                'message' => 'Terjadi kesalahan dalam respons.'
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'title' => 'Error!',
                'status' => 'error',
                'message' => 'Terjadi kesalahan server.'
            ], 500);
        }
    }

    public function restore(Node $node)
    {
        $this->authorize('restore', $node);
    }

    public function forceDelete(Node $node)
    {
        $this->authorize('forceDelete', $node);
    }
}
