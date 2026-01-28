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
                        @include('components.video-player', ['videoPath' => $lesson->video_path ?? ''])
                    @else
                        <div style="aspect-ratio: 16/9; background: #000; display: flex; align-items: center; justify-content: center; border-radius: 16px;">
                            <div style="text-align: center; color: white;">
                                <i class="fas fa-video-slash" style="font-size: 48px; opacity: 0.5; margin-bottom: 12px;"></i>
                                <h4>Không tìm thấy bài học</h4>
                            </div>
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

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Giới thiệu bài học</h5>
                    <p class="text-secondary">{!! nl2br(e($lesson->content ?? 'Trong bài học này, chúng ta sẽ tìm hiểu về cách sử dụng công cụ một cách hiệu quả nhất.')) !!}</p>
                </div>
            </div>

            @if($lesson->questions->count() > 0)
                <div class="card border-0 shadow-sm rounded-4 mb-4" id="quiz-section">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0 text-primary">
                            <i class="fas fa-question-circle me-2"></i> Bài kiểm tra kiến thức
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @if($quizResult)
                            <div class="alert {{ $quizResult->score == $quizResult->total_questions ? 'alert-success' : 'alert-warning' }} d-flex align-items-center rounded-3">
                                <i class="fas {{ $quizResult->score == $quizResult->total_questions ? 'fa-trophy' : 'fa-info-circle' }} me-3 fs-4"></i>
                                <div>
                                    <span class="fw-bold">Kết quả gần nhất:</span> {{ $quizResult->score }}/{{ $quizResult->total_questions }} câu đúng.
                                    @if($quizResult->score == $quizResult->total_questions)
                                        <p class="mb-0 small text-success">Xuất sắc! Bạn đã nắm vững kiến thức bài học này.</p>
                                    @else
                                        <p class="mb-0 small">Bạn có thể thử lại để đạt điểm tuyệt đối.</p>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('learn.quiz.submit', ['course' => $course->id, 'lesson' => $lesson->id]) }}" method="POST">
                            @csrf
                            @foreach($lesson->questions as $i => $question)
                                <div class="mb-4 p-3 border rounded-3 bg-light">
                                    <p class="fw-bold mb-3">Câu {{ $i + 1 }}: {{ $question->question_text }}</p>
                                    @foreach($question->options as $option)
                                        <div class="form-check custom-radio mb-2">
                                            <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" id="option{{ $option->id }}" required>
                                            <label class="form-check-label w-100" for="option{{ $option->id }}">
                                                {{ $option->option_text }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-bold w-100 rounded-3 shadow-sm">
                                <i class="fas fa-paper-plane me-2"></i> Gửi kết quả bài thi
                            </button>
                        </form>
                    </div>
                </div>
            @endif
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
