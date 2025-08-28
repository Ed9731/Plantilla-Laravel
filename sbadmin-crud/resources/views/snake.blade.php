@extends('layouts.app')

@section('title', 'Snake')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">🐍 Snake</h4>
                        <div class="d-flex gap-3 align-items-center">
                            <div><strong>Puntaje:</strong> <span id="score">0</span></div>
                            <div><strong>Récord:</strong> <span id="best">0</span></div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center mb-3">
                        <canvas id="board" width="600" height="480"></canvas>
                    </div>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <button id="btnPause" class="btn btn-outline-primary btn-sm">⏸️ Pausa</button>
                        <button id="btnRestart" class="btn btn-outline-danger btn-sm">🔄 Reiniciar</button>
                        <div class="d-flex align-items-center gap-2">
                            <label for="speed" class="form-label mb-0">Velocidad</label>
                            <input id="speed" type="range" min="4" max="20" value="10">
                        </div>
                    </div>
                    <p class="text-center text-muted mt-3 mb-0">
                        Controles: Flechas o WASD · Evita chocar contra las paredes y contigo mismo
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    #board {
        background: #0f0f12;
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(0,0,0,.25), inset 0 0 0 1px rgba(255,255,255,.05);
        image-rendering: pixelated;
    }
</style>

<script>
const TILE = 20;
