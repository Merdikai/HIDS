from django.contrib import admin
from .appearance_model import Theme, UserTheme


@admin.register(Theme)
class ThemeAdmin(admin.ModelAdmin):
    list_display = ('id', 'key', 'name', 'is_active')
    list_filter = ('is_active',)
    search_fields = ('key', 'name')


@admin.register(UserTheme)
class UserThemeAdmin(admin.ModelAdmin):
    list_display = ('user_id', 'role', 'theme', 'updated_at')
    list_filter = ('role',)
    search_fields = ('user_id',)
