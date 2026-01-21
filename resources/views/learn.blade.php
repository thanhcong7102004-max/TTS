@extends('layouts.app')

@section('content')
<div class="bg-dark text-white py-2 mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('courses.show', $course->slug) }}" class="text-white text-decoration-none small">
            <i class="fas fa-chevron-left me-2"></i> Quay lại trang chi tiết
        </a>
        <h6 class="mb-0 fw-bold">{{ $course->title }}</h6>
        <div class="small">Tiến độ bài học</div>
    </div>
</div>

<div class="container-fluid px-lg-5 py-4">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="row g-4">
        <!-- Main content: Video player -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm overflow-hidden mb-4 rounded-4">
                <div class="card-body p-0">
                    @if($lesson)
                        <div class="ratio ratio-16x9 bg-black">
                            @php
                                $video_path = $lesson->video_path;
                                $isYouTube = str_contains($video_path, 'youtube.com') || str_contains($video_path, 'youtu.be');
                                $isVimeo = str_contains($video_path, 'vimeo.com');
                                $vimeo_id = '';
                                if ($isVimeo && preg_match('/vimeo\.com\/(?:video\/)?([0-9]+)/', $video_path, $matches)) {
                                    $vimeo_id = $matches[1];
                                }
                            @endphp

                            @if($isYouTube)
                                @php
                                    $video_id = '';
                                    if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $video_path, $match)) {
                                        $video_id = $match[1];
                                    }
                                @endphp
                                @if($video_id)
                                    <div id="player"></div>
                                @else
                                    <div class="p-5 text-center text-white">Lỗi đường dẫn Video YouTube</div>
                                @endif
                            @elseif($isVimeo && $vimeo_id)
                                <div id="vimeo-player" data-vimeo-id="{{ $vimeo_id }}"></div>
                            @else
                                <video id="lesson-video" controls autoplay class="w-100 h-100">
                                    <source src="{{ str_starts_with($video_path, 'http') ? $video_path : asset('storage/' . $video_path) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @endif
                        </div>
                    @else
                        <div class="p-5 text-center bg-light">
                            <i class="fas fa-video-slash fa-4x text-muted opacity-25 mb-3"></i>
                            <h4>Không tìm thấy bài học</h4>
                        </div>
                    @endif
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold m-0">{{ $lesson ? $lesson->title : 'Chọn một bài học' }}</h4>
                @if($lesson)
                    <div>
                        @if(!isset($completed[$lesson->id]) || ! $completed[$lesson->id])
                            <button id="mark-current" class="btn btn-primary px-4 rounded-pill fw-bold" data-lesson-id="{{ $lesson->id }}">
                                <i class="fas fa-check-circle me-2"></i> Hoàn thành bài học
                            </button>
                        @else
                            <button class="btn btn-success px-4 rounded-pill fw-bold" disabled>
                                <i class="fas fa-check-double me-2"></i> Đã hoàn thành
                            </button>
                        @endif
                    </div>
                @endif
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Giới thiệu bài học</h5>
                    <p class="text-secondary">Trong bài học này, chúng ta sẽ tìm hiểu về cách sử dụng công cụ một cách hiệu quả nhất. Đây là kiến thức quan trọng làm nền tảng cho các phần tiếp theo của khóa học.</p>
                </div>
            </div>
        </div>

        <!-- Sidebar: Lessons list -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Nội dung khóa học</h5>
                </div>
                <div class="list-group list-group-flush overflow-auto border-0" style="max-height: 80vh;">
                    @foreach($lessons as $l)
                        <a href="{{ route('learn.show', ['course' => $course->slug, 'lesson' => $l->id]) }}" 
                           class="list-group-item list-group-item-action border-0 py-3 px-4 d-flex align-items-center {{ isset($lesson) && $lesson->id == $l->id ? 'bg-light border-start border-4 border-primary' : '' }}"
                           id="lesson-item-{{ $l->id }}">
                            <div class="me-3">
                                @if(isset($completed[$l->id]) && $completed[$l->id])
                                    <i class="fas fa-check-circle text-success fs-5"></i>
                                @else
                                    <i class="far fa-play-circle text-muted fs-5"></i>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <span class="small d-block text-muted">Bài {{ $l->position }}</span>
                                <span class="fw-bold small">{{ $l->title }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .list-group-item-action:hover {
        background-color: #f8f9fa;
    }
    .border-primary {
        border-color: var(--primary-color) !important;
    }
    .text-primary {
        color: var(--primary-color) !important;
    }
</style>

@push('scripts')
<script src="https://www.youtube.com/iframe_api"></script>
<script src="https://player.vimeo.com/api/player.js"></script>
<script>
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const courseId = {{ $course->id }};
    const lessonId = {{ $lesson->id ?? 0 }};
    const savedTime = {{ $currentTime ?? 0 }};
    
    let player; // YouTube player instance
    let vimeoPlayer; // Vimeo player instance

    // YouTube API Callback
    function onYouTubeIframeAPIReady() {
        const videoId = '{{ $video_id ?? "" }}';
        if (!videoId) return;

        player = new YT.Player('player', {
            height: '100%',
            width: '100%',
            videoId: videoId,
            playerVars: {
                'autoplay': 1,
                'controls': 1,
                'rel': 0,
                'start': savedTime
            },
            events: {
                'onReady': onPlayerReady,
                'onStateChange': onPlayerStateChange
            }
        });
    }

    function onPlayerReady(event) {
        // Optional: Player is ready
    }

    let progressInterval;
    function onPlayerStateChange(event) {
        if (event.data == YT.PlayerState.PLAYING) {
            progressInterval = setInterval(saveVideoProgress, 5000); // Save every 5 seconds
        } else {
            clearInterval(progressInterval);
            saveVideoProgress(); // Save when paused or stopped
        }
    }

    // Vimeo Integration
    const vimeoContainer = document.getElementById('vimeo-player');
    if (vimeoContainer) {
        const vimeoId = vimeoContainer.dataset.vimeoId;
        vimeoPlayer = new Vimeo.Player(vimeoContainer, {
            id: vimeoId,
            width: 640,
            autoplay: true
        });

        // Set saved time
        if (savedTime > 0) {
            vimeoPlayer.setCurrentTime(savedTime).catch(function(error) {
                console.error('Vimeo setCurrentTime error:', error);
            });
        }

        vimeoPlayer.on('play', function() {
            progressInterval = setInterval(saveVimeoProgress, 5000);
        });

        vimeoPlayer.on('pause', function() {
            clearInterval(progressInterval);
            saveVimeoProgress();
        });

        vimeoPlayer.on('ended', function() {
            clearInterval(progressInterval);
            saveVimeoProgress();
        });
    }

    async function saveVimeoProgress() {
        if (!vimeoPlayer) return;
        const time = await vimeoPlayer.getCurrentTime();
        saveToServer(Math.floor(time));
    }

    async function saveVideoProgress() {
        if (!player || typeof player.getCurrentTime !== 'function') return;
        const currentTime = Math.floor(player.getCurrentTime());
        if (currentTime <= 0) return;
        saveToServer(currentTime);
    }

    async function saveToServer(time) {
        if (time <= 0) return;
        try {
            await fetch(`/learn/${courseId}/lessons/${lessonId}/progress`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ time: time })
            });
        } catch (err) {
            console.error('Error saving progress:', err);
        }
    }

    // Support for Local Video if used
    const localVideo = document.getElementById('lesson-video');
    if (localVideo) {
        localVideo.currentTime = savedTime;
        localVideo.ontimeupdate = function() {
            // throttle saving
            if (Math.floor(localVideo.currentTime) % 10 === 0) {
                 saveToServer(Math.floor(localVideo.currentTime));
            }
        };
    }

    async function markCompleted(courseId, lessonId, button) {
        try {
            const res = await fetch(`/learn/${courseId}/lessons/${lessonId}/complete`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            });

            if (!res.ok) throw new Error('Network response was not ok');
            const json = await res.json();

            // update UI
            const item = document.getElementById('lesson-item-' + lessonId);
            if (item) {
                const iconDiv = item.querySelector('.me-3');
                if (iconDiv) {
                    iconDiv.innerHTML = '<i class="fas fa-check-circle text-success fs-5"></i>';
                }
            }

            if (button && button.tagName === 'BUTTON') {
                button.className = 'btn btn-success px-4 rounded-pill fw-bold';
                button.innerHTML = '<i class="fas fa-check-double me-2"></i> Đã hoàn thành';
                button.disabled = true;
            }

        } catch (err) {
            console.error(err);
            alert('Could not mark lesson completed.');
        }
    }

    document.addEventListener('click', function(e) {
        if (e.target.matches('.mark-complete')) {
            const lessonId = e.target.dataset.lessonId;
            const courseId = {{ $course->id }};
            markCompleted(courseId, lessonId, e.target);
        }

        if (e.target && e.target.id === 'mark-current') {
            const lessonId = e.target.dataset.lessonId;
            const courseId = {{ $course->id }};
            markCompleted(courseId, lessonId, e.target);
        }
    });
</script>
@endpush

@endsection
