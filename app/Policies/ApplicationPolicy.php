public function view(User $user, Application $application){
    return $user->id === $application->user_id || $user->role === 'admin';
}
