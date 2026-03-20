from django.urls import path
from .appearance_views import get_user_theme, set_user_theme

urlpatterns = [
    path('get-user-theme/', get_user_theme),
    path('set-user-theme/', set_user_theme),
]
