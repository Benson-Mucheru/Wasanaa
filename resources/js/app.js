import './bootstrap';
import Amplitude from 'amplitudejs';
import persist from '@alpinejs/persist';
window.Amplitude = Amplitude;

window.addEventListener('alpine:init', () => {
    Alpine.store('player', {
        ActiveSong: Alpine.$persist({}),
        currentSongName: Alpine.$persist(''),
        currentArtist: Alpine.$persist(''),
        currentArtistId: Alpine.$persist(''),
        currentCover: Alpine.$persist(''),
        currentId: Alpine.$persist(''),
        currentPlaying: Alpine.$persist(null),
        currentTimePlayed: Alpine.$persist(0),
        currentSongDuration: Alpine.$persist(0),
        currentSongPlayedPercentage: Alpine.$persist(0),
        mobilePlayer: false,
        on: true,
        tracks: Alpine.$persist([]),
        index: Alpine.$persist(0),
        shuffle: Alpine.$persist(false),
        repeat: Alpine.$persist(false),

        init() {
            this.currentPlaying = null;
        },

        //Initializing AmplitudeJs
        initAmplitude() {
            Amplitude.init({
                songs: this.tracks,
                callbacks: {
                    play: () => this.on = false,
                    pause: () => this.on = true,
                    song_change: () => {
                        this.ActiveSong = Amplitude.getActiveSongMetadata();
                        this.currentSongName = this.ActiveSong.name;
                        this.currentArtist = this.ActiveSong.artist;
                        this.currentCover = this.ActiveSong.cover_art_url;
                        this.currentId = Amplitude.getActiveSongMetadata().id;
                        this.index = Amplitude.getActiveSongMetadata().index;
                        this.currentPlaying = Amplitude.getActiveSongMetadata().id;
                        console.log( Amplitude.getAudio())
                    },
                    timeupdate: () => {
                        this.currentSongPlayedPercentage = Amplitude.getSongPlayedPercentage();
                    }
                },
            });
        },

        //Song Info
        getSongInfo() {
            this.ActiveSong = Amplitude.getActiveSongMetadata();
            this.currentSongName = this.ActiveSong.name;
            this.currentArtist = this.ActiveSong.artist;
            this.currentCover = this.ActiveSong.cover_art_url;
        },

        //set Repeat
        repeatToggle() {
            this.repeat = !this.repeat;
            Amplitude.setRepeat(this.repeat);
        },

        //set Shuffle
        shuffleToggle() {
            this.shuffle = !this.shuffle;
            Amplitude.setShuffle(this.shuffle);
        },

        //set Repeat and Shuffle
        setRnS() {
            Amplitude.setRepeat(this.repeat);
            Amplitude.setShuffle(this.shuffle);
        },

        //plays
        play() {
            this.currentPlaying = Amplitude.getActiveSongMetadata().id;
            Amplitude.play();
        },

        //pauses
        pause() {
            this.currentPlaying = null;
            Amplitude.pause();
        },

        //Loops through track array adding '/' on each song url
        trackUrl() {
            this.tracks.forEach(track => {
                track.url = '/' + track.url;
            });
        },

        playAll(artist_id, tracks) {
            if(this.tracks.length <= 0){
                return;
            }
            if (this.currentArtistId != artist_id) {
                Amplitude.stop()
                this.tracks = tracks;
                this.index = 0;

                this.trackUrl();
                this.initAmplitude();

                Amplitude.playSongAtIndex(this.index);
                this.currentArtistId = artist_id;
                this.getSongInfo();
                this.currentId = this.ActiveSong.id;
                this.currentPlaying = this.ActiveSong.id;
                this.setRnS();
                return;
            }

            if (Amplitude.getPlayerState() == 'playing') {
                this.pause();
                return;
            }

            if (Amplitude.getPlayerState() == 'paused') {
                this.play();
                return;
            }

            if (Amplitude.getPlayerState() == 'stopped') {
                this.tracks = tracks;

                this.trackUrl();
                this.initAmplitude();
                this.getSongInfo();

                Amplitude.playSongAtIndex(this.index);
                this.currentArtistId = artist_id;
                this.currentId = this.ActiveSong.id;
                this.currentPlaying = this.ActiveSong.id;
                this.setRnS();
                return;
            }
        },

        playPause() {
            if (Amplitude.getPlayerState() == 'playing') {
                this.pause();
                return;
            }

            if (Amplitude.getPlayerState() == 'paused') {
                this.play();
                return;
            }

            if (Amplitude.getPlayerState() == 'stopped') {
                this.initAmplitude();

                this.currentId = Amplitude.getActiveSongMetadata().id;
                this.currentArtistId = Amplitude.getActiveSongMetadata().artist_id;
                this.currentPlaying = Amplitude.getActiveSongMetadata().id;
                Amplitude.playSongAtIndex(this.index)
                this.setRnS();
                return;
            }
        },

        updatePlayer(tracks, index) {
            this.tracks = tracks;
            this.index = index;

            if (Amplitude.getPlayerState() == 'playing' && this.tracks[this.index].id === Amplitude.getActiveSongMetadata().id) {
                this.currentPlaying = null;
                this.index = '';
                Amplitude.pause();
                return;
            } else if (Amplitude.getPlayerState() == 'paused' && this.tracks[this.index].id === Amplitude.getActiveSongMetadata().id) {
                this.currentPlaying = Amplitude.getActiveSongMetadata().id;
                this.index = Amplitude.getActiveSongMetadata().index;
                Amplitude.play();
                return;
            } else {
                Amplitude.stop();
            }

            if (Amplitude.getPlayerState() == 'stopped') {
                this.trackUrl();
                this.initAmplitude();
                this.setRnS();
            }
            this.getSongInfo();
            Amplitude.playSongAtIndex(this.index);
            this.currentId = Amplitude.getActiveSongMetadata().id;
            this.currentPlaying = Amplitude.getActiveSongMetadata().id;
            this.currentArtistId = Amplitude.getActiveSongMetadata().artist_id;
        }
    });
})
